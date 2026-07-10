document.addEventListener('DOMContentLoaded', () => {
    document.querySelector('form').addEventListener('submit', function (event) {
        let isValid = true;

        // Clear all previous errors
        const errorElements = document.querySelectorAll('.error');
        errorElements.forEach(el => el.textContent = '');

        // Field validations
        const studentName = document.getElementById('Sname').value.trim();
        const mobileNo = document.getElementById('mobileNo').value.trim();
        const studentId = document.getElementById('StudentId').value.trim();
        const date = document.getElementById('date').value.trim();
        const course = document.getElementById('course').value.trim();
        const semester = document.getElementById('sem').value.trim();
        const roomNo = document.getElementById('roomNo').value.trim();
        const guardianName = document.getElementById('family').value.trim();
        const guardianMobileNo = document.getElementById('FmobileNo').value.trim();
        const purpose = document.getElementById('purpose').value.trim();
        const wardenName = document.getElementById('WardenName').value.trim();
        const wardenEmail = document.getElementById('WardenEmail').value.trim();

        // Regex patterns
        const mobileNoRegex = /^[0-9]{10}$/;
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        // Validation checks
        if (!studentName) {
            document.getElementById('Sname_error').textContent = "*Student name is required.";
            isValid = false;
        }

        if (!mobileNo || !mobileNoRegex.test(mobileNo)) {
            document.getElementById('mobileNo_error').textContent = "*Enter a valid 10-digit mobile number.";
            isValid = false;
        }

        if (!studentId) {
            document.getElementById('studentId_error').textContent = "*Student ID is required.";
            isValid = false;
        }

        if (!date) {
            document.getElementById('date_error').textContent = "*Date is required.";
            isValid = false;
        }

        if (!course) {
            document.getElementById('course_error').textContent = "*Course is required.";
            isValid = false;
        }

        if (!semester) {
            document.getElementById('sem_error').textContent = "*Semester is required.";
            isValid = false;
        }

        if (!roomNo) {
            document.getElementById('room_error').textContent = "*Room number is required.";
            isValid = false;
        }

        if (!guardianName) {
            document.getElementById('Pname_error').textContent = "*Parent / Local Guardian name is required.";
            isValid = false;
        }

        if (!guardianMobileNo || !mobileNoRegex.test(guardianMobileNo)) {
            document.getElementById('Fmobile_error').textContent = "*Enter a valid 10-digit guardian mobile number.";
            isValid = false;
        }

        if (!purpose) {
            document.getElementById('purpose_error').textContent = "*Purpose is required.";
            isValid = false;
        }

        if (!wardenName) {
            document.getElementById('Wname_error').textContent = "*Warden name is required.";
            isValid = false;
        }

        if (!wardenEmail || !emailRegex.test(wardenEmail)) {
            document.getElementById('Wemail_error').textContent = "*Enter a valid email address.";
            isValid = false;
        }

        // Prevent form submission if validation fails
        if (!isValid) {
            event.preventDefault();
        }
    });
});
