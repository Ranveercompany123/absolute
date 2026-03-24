<?php

defined('BASEPATH') or exit('No direct script access allowed');

class CpfService
{
    protected $CI;

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->CI->load->model('CpfRate_model');
        $this->CI->load->model('Xin_model');
        $this->CI->load->model('CpfSetting_model');
    }

    /* ------------------------------------------------------------
 * CPF Age (Age attained in contribution month)
 * ------------------------------------------------------------ */
    private function getAge($dob, $pay_month)
    {
        // End of payroll month (CPF rule)
        $payDate = new DateTime('last day of 01-'.$pay_month);
        $dobDate = new DateTime($dob);

        return $dobDate->diff($payDate)->y;
    }

    /* ------------------------------------------------------------
 * CPF Age Bands
 * ------------------------------------------------------------ */
    private function getAgeBand($age)
    {
        if ($age <= 55) {
            return [0, 55];
        }
        if ($age <= 60) {
            return [56, 60];
        }
        if ($age <= 65) {
            return [61, 65];
        }
        if ($age <= 70) {
            return [66, 70];
        }

        return [71, 120];
    }

    /* ------------------------------------------------------------
     * Determine PR Year (0 = PR Year 1, 1 = PR Year 2, 2 = PR Year 3+)
     * ------------------------------------------------------------ */
    private function getPrYear($pr_date, $pay_month)
    {
        if (!$pr_date) {
            return 0;
        } // assume PR1 if missing
        $start = new DateTime($pr_date);
        $pay = new DateTime('01-'.$pay_month);

        $diff = $start->diff($pay)->y;

        return $diff >= 2 ? 2 : $diff;  // 2 = PR3+
    }

    /* ------------------------------------------------------------
     * MAIN DYNAMIC CPF CALCULATION
     * ------------------------------------------------------------ */
    public function compute(
        float $ow,
        float $aw,
        string $dob,
        string $pay_month,
        int $immigration_id,        // 1=SC, 2=PR, 3=Foreign
        ?string $pr_effective_date,
        string $pr_scheme           // GG, FG, FULL
    ): array {
        $setting = $this->CI->CpfSetting_model->getByYear((int) date('Y', strtotime('01-'.$pay_month)));
        /* ============================================================
            * 1) FOREIGN → NO CPF
        * ============================================================ */
        if ($immigration_id == 3) {
            return $this->zeroResult($ow, $aw);
        }

        /* ============================================================
            * 2) BASIC SANITISATION + CEILINGS
        * ============================================================ */
        $ow = max(0, $ow);
        $aw = max(0, $aw);

        $ow_paid = min($ow, $setting->ow_ceiling);
        $monthIndex = (int) date('n', strtotime('01-'.$pay_month));
        $annualOW = $ow_paid * $monthIndex;

        $aw_left = max(0, $setting->aw_annual_ceiling - $annualOW);
        $aw_paid = min($aw, $aw_left);

        $tw = $ow_paid + $aw_paid;

        if ($tw <= 50) {
            return $this->zeroResult($ow_paid, $aw_paid);
        }

        /* ============================================================
            * 3) AGE BAND + SCHEME RESOLUTION
        * ============================================================ */
        $age = $this->getAge($dob, $pay_month);
        $band = $this->getAgeBand($age);
        // print_r($band);
        // Determine PR year code
        $pr_code = 0;
        if ($immigration_id == 2) {
            $pr_year = $this->getPrYear($pr_effective_date, $pay_month);
            if ($pr_year == 0) {
                $pr_code = 1;
            } elseif ($pr_year == 1) {
                $pr_code = 2;
            }
        }

        // SC always FULL
        $scheme = ($immigration_id == 1) ? 'FULL' : $pr_scheme;

        /* ============================================================
            * 4) FETCH THE CPF FORMULA ROW
        * ============================================================ */
        $cpf_year = (int) date('Y', strtotime('01-'.$pay_month));
        $rate = $this->CI->CpfRate_model->findRate(
            $cpf_year,
            $scheme,
            $pr_code,
            $band[0],
            $band[1],
            $tw
        );

        if (!$rate) {
            return $this->zeroResult($ow_paid, $aw_paid);
        }

        /* ============================================================
            * 5) APPLY DYNAMIC FORMULAS
        * ============================================================ */

        // Total CPF formula from DB (PDF style)
        $total_cpf_raw = $this->computeFormula($rate->total_formula, $ow_paid, $aw_paid, $tw);

        // Employee CPF formula from DB (PDF style)
        $employee_cpf_raw = $this->computeFormula($rate->employee_formula, $ow_paid, $aw_paid, $tw);

        /* ------------------ ROUNDING ------------------ */
        $emp = floor($employee_cpf_raw);           // employee always floor
        $tot = round($total_cpf_raw);              // total round nearest
        $er = $tot - $emp;                        // employer remainder

        /* ------------------ APPLY MAX CAPS ------------------ */
        // if ($rate->max_total !== null) {
        // if ($rate->max_total !== null && $rate->max_total !== '0.00') {
        //     $tot = min($tot, $rate->max_total);
        //     if ($emp > $rate->max_employee) {
        //         $emp = $rate->max_employee;
        //     }
        //     $er = $tot - $emp;
        // }

        /* ============================================================
            * 6) BUILD RESULT ARRAY
        ß* ============================================================ */
        return [
            'ow_paid' => $ow_paid,
            'aw_paid' => $aw_paid,

            'ow_cpf_employee' => $emp,
            'ow_cpf_employer' => $er,

            'aw_cpf_employee' => 0,
            'aw_cpf_employer' => 0,

            'ow_cpf' => $emp + $er,
            'aw_cpf' => 0,

            'cpf_employee_total' => $emp,
            'cpf_employer_total' => $er,
            'cpf_total' => $tot,
        ];
    }

    private function zeroResult($ow, $aw)
    {
        return [
            'ow_paid' => $ow,
            'aw_paid' => $aw,
            'ow_cpf_employee' => 0,
            'ow_cpf_employer' => 0,
            'aw_cpf_employee' => 0,
            'aw_cpf_employer' => 0,
            'ow_cpf' => 0,
            'aw_cpf' => 0,
            'cpf_employee_total' => 0,
            'cpf_employer_total' => 0,
            'cpf_total' => 0,
        ];
    }

    // private function computeFormula($formula, $OW, $AW, $TW)
    // {
    //     if (!$formula || strtolower(trim($formula)) === 'nil') {
    //         return 0;
    //     }

    //     /* ----------------------------------------
    //  * 1. Remove notes like "* Max. of $2,738"
    //  * ---------------------------------------- */
    //     $formula = preg_replace('/\*.*$/', '', $formula);

    //     /* ----------------------------------------
    //  * 2. Remove square brackets
    //  * ---------------------------------------- */
    //     $formula = str_replace(['[', ']'], '', $formula);

    //     /* ----------------------------------------
    //  * 3. Convert ONLY explicit percentages
    //  *    16% → (16/100) *
    //  * ---------------------------------------- */
    //     $formula = preg_replace(
    //         '/(\d+(\.\d+)?)\s*%/',
    //         '($1/100) *',
    //         $formula
    //     );

    //     /* ----------------------------------------
    //  * 4. Insert missing multiplication
    //  *    ONLY if NOT percentage
    //  *    0.54 (TW - 500) → 0.54 * (TW - 500)
    //  * ---------------------------------------- */
    //     $formula = preg_replace(
    //         '/(?<!\/100\))\b(\d+(\.\d+)?)\s*\(/',
    //         '$1 * (',
    //         $formula
    //     );

    //     /* ----------------------------------------
    //  * 5. Replace variables
    //  * ---------------------------------------- */
    //     $formula = str_replace(
    //         ['TW', 'OW', 'AW'],
    //         [$TW, $OW, $AW],
    //         $formula
    //     );

    //     /* ----------------------------------------
    //  * 6. Convert "$500" → "500"
    //  * ---------------------------------------- */
    //     $formula = preg_replace('/\$(\d+)/', '$1', $formula);

    //     /* ----------------------------------------
    //  * 7. Cleanup whitespace
    //  * ---------------------------------------- */
    //     $formula = preg_replace('/\s+/', ' ', trim($formula));

    //     /* ----------------------------------------
    //  * 8. SAFETY: math-only expression
    //  * ---------------------------------------- */
    //     if (!preg_match('/^[0-9\.\+\-\*\/\(\)\s]+$/', $formula)) {
    //         return 0;
    //     }

    //     // Debug if needed
    //     // echo $formula;

    //     return eval("return $formula;");
    // }

    private function computeFormula($formula, $OW, $AW, $TW)
    {
        if (!$formula || strtolower(trim($formula)) === 'nil') {
            return 0;
        }

        /* ------------------------------------------------
     * 1. REMOVE ONLY THE "Max. of ..." LINE
     * ------------------------------------------------ */
        $formula = preg_replace('/\*\s*Max\.?.*$/im', '', $formula);

        /* ------------------------------------------------
     * 2. REMOVE FOOTNOTE SYMBOLS ([ ] and *)
     * ------------------------------------------------ */
        $formula = str_replace(['[', ']', '*'], '', $formula);

        /* ------------------------------------------------
     * 3. CONVERT ONLY EXPLICIT PERCENTAGES
     *    18.5% → (18.5/100) *
     * ------------------------------------------------ */
        $formula = preg_replace(
            '/(\d+(\.\d+)?)\s*%/',
            '($1/100) *',
            $formula
        );

        /* ------------------------------------------------
     * 4. INSERT MISSING MULTIPLICATION
     *    0.54 (TW - 500) → 0.54 * (TW - 500)
     * ------------------------------------------------ */
        $formula = preg_replace(
            '/(?<!\/100\))\b(\d+(\.\d+)?)\s*\(/',
            '$1 * (',
            $formula
        );

        /* ------------------------------------------------
            * 5. REPLACE VARIABLES
        * ------------------------------------------------ */
        $formula = str_replace(
            ['OW', 'AW', 'TW'],
            [$OW, $AW, $TW],
            $formula
        );

        /* ------------------------------------------------
            * 6. CONVERT "$500" → "500"
        * ------------------------------------------------ */
        $formula = preg_replace('/\$(\d+)/', '$1', $formula);

        /* ------------------------------------------------
            * 7. CLEANUP
        * ------------------------------------------------ */
        $formula = preg_replace('/\s+/', ' ', trim($formula));

        /* ------------------------------------------------
            * 8. SAFETY CHECK
        * ------------------------------------------------ */
        if (!preg_match('/^[0-9\.\+\-\*\/\(\)\s]+$/', $formula)) {
            return 0;
        }

        return eval("return $formula;");
    }
}
