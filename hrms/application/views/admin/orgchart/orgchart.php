<div class="card">
  <h6 class="card-header d-flex justify-content-between align-items-center">
    <?php echo $this->lang->line('xin_org_chart_title'); ?>

    <button
      type="button"
      class="btn btn-sm btn-success"
      id="exportBtn"
    >
      Export
    </button>
  </h6>

  <div class="card-block">
    <div
      id="chart-containeer"
      style="overflow:auto; text-align:center; background:#fff;"
    >
      <img
        id="orgChartImg"
        src="<?php echo base_url(); ?>uploads/org_chart/absolute_char.png"
        alt="Organization Chart"
        style="max-width:100%; height:auto;"
      >
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

  const img = document.getElementById("orgChartImg");
  const exportBtn = document.getElementById("exportBtn");

  if (!img || !exportBtn) return;

  exportBtn.addEventListener("click", function () {
    const link = document.createElement("a");
    link.href = img.src;
    link.download = "organization_chart.png";
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  });

});
</script>
