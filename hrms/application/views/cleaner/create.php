<form method="post">
    Name: <input type="text" name="name" required><br>
    NRIC/FIN: <input type="text" name="nric_fin"><br>
    Contact: <input type="text" name="contact"><br>
    Email: <input type="email" name="email"><br>

    Skill:
    <select name="skill_type">
        <option value="Residential">Residential</option>
        <option value="Office">Office</option>
        <option value="Industrial">Industrial</option>
    </select><br>

    Experience (Years): <input type="number" name="experience_years"><br>

    NEA Certified:
    <select name="nea_certified">
        <option value="Yes">Yes</option>
        <option value="No">No</option>
    </select><br>

    MOM Work Permit:
    <select name="mom_work_permit">
        <option value="Yes">Yes</option>
        <option value="No">No</option>
    </select><br>

    <button type="submit">Save Cleaner</button>
</form>
