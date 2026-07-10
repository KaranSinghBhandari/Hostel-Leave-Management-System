document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form');

    form.addEventListener('submit', function (event) {
        let isValid = true;

        // Clear all previous errors
        document.querySelectorAll('.error').forEach((el) => {
            el.textContent = '';
        });

        // Retrieve input values
        const studentName = document.getElementById('studentName').value.trim();
        const mobileNo = document.getElementById('mobileNo').value.trim();
        const studentUid = document.getElementById('studentUid').value.trim();
        const date = document.getElementById('date').value.trim();
        const course = document.getElementById('course').value.trim();
        const semester = document.getElementById('sem').value.trim();
        const roomNo = document.getElementById('roomNo').value.trim();
        const homeTown = document.getElementById('homeTown').value.trim();
        const fatherName = document.getElementById('fatherName').value.trim();
        const motherName = document.getElementById('motherName').value.trim();
        const parentMobile = document.getElementById('parentMobile').value.trim();
        const guardianName = document.getElementById('guardianName').value.trim();
        const guardianMobile = document.getElementById('guardianMobile').value.trim();
        const leavingDate = document.getElementById('leavingDate').value.trim();
        const returnDate = document.getElementById('returnDate').value.trim();
        const address = document.getElementById('address').value.trim();
        const purpose = document.getElementById('purpose').value.trim();
        const ccName = document.getElementById('ccName').value.trim();
        const ccEmail = document.getElementById('ccEmail').value.trim();
        const wardenName = document.getElementById('WardenName').value.trim();
        const wardenEmail = document.getElementById('wardenEmail').value.trim();

        // Regular expressions
        const mobileNoRegex = /^[0-9]{10}$/;
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        // Validate fields
        if (!studentName) {
            document.getElementById('Sname_error').textContent = '*Student Name is required.';
            isValid = false;
        }

        if (!mobileNo || !mobileNoRegex.test(mobileNo)) {
            document.getElementById('Smobile_error').textContent = '*Enter a valid 10-digit Mobile Number.';
            isValid = false;
        }

        if (!studentUid) {
            document.getElementById('Sid_error').textContent = '*Student UID is required.';
            isValid = false;
        }

        if (!date) {
            document.getElementById('date_error').textContent = '*Date is required.';
            isValid = false;
        }

        if (!course) {
            document.getElementById('course_error').textContent = '*Course is required.';
            isValid = false;
        }

        if (!semester) {
            document.getElementById('sem_error').textContent = '*Semester is required.';
            isValid = false;
        }

        if (!roomNo) {
            document.getElementById('room_error').textContent = '*Room Number is required.';
            isValid = false;
        }

        if (!homeTown) {
            document.getElementById('town_error').textContent = '*Home Town is required.';
            isValid = false;
        }

        if (!fatherName) {
            document.getElementById('Fname_error').textContent = '*Father Name is required.';
            isValid = false;
        }

        if (!motherName) {
            document.getElementById('Mname_error').textContent = '*Mother Name is required.';
            isValid = false;
        }

        if (!parentMobile || !mobileNoRegex.test(parentMobile)) {
            document.getElementById('Pmobile_error').textContent = '*Enter a valid 10-digit Parent Mobile Number.';
            isValid = false;
        }

        if (guardianMobile && !mobileNoRegex.test(guardianMobile)) {
            document.getElementById('guardianMobile').nextElementSibling.textContent = '*Enter a valid 10-digit Guardian Mobile Number.';
            isValid = false;
        }

        if (!leavingDate) {
            document.getElementById('Ldate_error').textContent = '*Leaving Date is required.';
            isValid = false;
        }

        if (!returnDate) {
            document.getElementById('Rdate_error').textContent = '*Return Date is required.';
            isValid = false;
        } else if (returnDate <= leavingDate) {
            document.getElementById('Rdate_error').textContent = '*Return Date must be after Leaving Date.';
            isValid = false;
        }

        if (!address) {
            document.getElementById('address_error').textContent = '*Address is required.';
            isValid = false;
        }

        if (!purpose) {
            document.getElementById('purpose_error').textContent = '*Purpose is required.';
            isValid = false;
        }

        if (!ccName) {
            document.getElementById('Cname_error').textContent = '*Class Coordinator Name is required.';
            isValid = false;
        }

        if (!ccEmail || !emailRegex.test(ccEmail)) {
            document.getElementById('Cemail_error').textContent = '*Enter a valid Class Coordinator Email.';
            isValid = false;
        }

        if (!wardenName) {
            document.getElementById('Wname_error').textContent = '*Warden Name is required.';
            isValid = false;
        }

        if (!wardenEmail || !emailRegex.test(wardenEmail)) {
            document.getElementById('Wemail_error').textContent = '*Enter a valid Warden Email.';
            isValid = false;
        }

        // Prevent form submission if invalid
        if (!isValid) {
            event.preventDefault();
        }
    });
});
