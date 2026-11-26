<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Personal Details Form</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #dbeafe, #fce7f3);
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 30px 15px;
}

.container {
    width: 100%;
    max-width: 520px;
    background: white;
    padding: 35px;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

h2 {
    text-align: center;
    color: #2563eb;
    margin-bottom: 10px;
}

.subtitle {
    text-align: center;
    color: #777;
    margin-bottom: 25px;
    font-size: 14px;
}

.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    margin-bottom: 7px;
    font-weight: bold;
    color: #333;
}

input,
textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 7px;
    font-size: 15px;
}

textarea {
    resize: vertical;
    min-height: 80px;
}

input:focus,
textarea:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 5px #bfdbfe;
}

input[readonly] {
    background: #f3f4f6;
}

#nicMessage,
#mobileMessage {
    display: block;
    margin-top: 6px;
    font-size: 13px;
}

.buttons {
    display: flex;
    gap: 12px;
    margin-top: 20px;
}

button {
    flex: 1;
    padding: 13px;
    border: none;
    border-radius: 7px;
    color: white;
    font-size: 15px;
    cursor: pointer;
}

.submit-btn {
    background: #2563eb;
}

.submit-btn:hover {
    background: #1d4ed8;
}

.clear-btn {
    background: #ef4444;
}

.clear-btn:hover {
    background: #dc2626;
}

.result {
    margin-top: 28px;
    padding: 22px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 12px;
    overflow-wrap: anywhere;
}

.result h3 {
    color: #1d4ed8;
    margin-bottom: 15px;
}

.result p {
    margin-bottom: 12px;
    line-height: 1.6;
}

.success {
    background: #dcfce7;
    color: #166534;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 18px;
}

.error {
    background: #fee2e2;
    color: #b91c1c;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 18px;
}

@media (max-width: 500px) {
    .container {
        padding: 24px 18px;
    }
}

</style>

</head>

<body>

<?php
$name = "";
$nic = "";
$birthdate = "";
$age = "";
$address = "";
$mobile = "";

$submitted = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $nic = trim($_POST["nic"] ?? "");
    $birthdate = $_POST["birthdate"] ?? "";
    $address = trim($_POST["address"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");

    if (
        $name == "" ||
        $nic == "" ||
        $birthdate == "" ||
        $address == "" ||
        $mobile == ""
    ) {
        $error = "Please fill in all fields.";
    }
    elseif (!preg_match('/^([0-9]{9}[vVxX]|[0-9]{12})$/', $nic)) {
        $error = "Invalid NIC number!";
    }
    elseif (!preg_match('/^(?:\+94|0)7[0-9]{8}$/', $mobile)) {
        $error = "Invalid mobile number!";
    }
    else {

        $birth = DateTime::createFromFormat('!Y-m-d', $birthdate);
        $today = new DateTime('today');

        if (
            !$birth ||
            $birth->format('Y-m-d') !== $birthdate ||
            $birth > $today
        ) {
            $error = "Please enter a valid birth date.";
        }
        else {
            $age = $birth->diff($today)->y;
            $submitted = true;
        }
    }
}
?>

<div class="container">

    <h2>👤 Personal Details</h2>

    <p class="subtitle">
        Enter your personal information below
    </p>

    <?php if ($error != ""): ?>
        <div class="error" id="errorBox">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <!-- PERSONAL DETAILS FORM -->

    <form method="POST" action="" id="personalForm">

        <div class="form-group">

            <label for="name">Full Name</label>

            <input
                type="text"
                id="name"
                name="name"
                placeholder="Enter your full name"
                value="<?php echo htmlspecialchars($name); ?>"
                required>

        </div>

        <div class="form-group">

            <label for="nic">NIC Number</label>

            <input
                type="text"
                id="nic"
                name="nic"
                placeholder="Enter NIC number"
                maxlength="12"
                value="<?php echo htmlspecialchars($nic); ?>"
                required>

            <small id="nicMessage"></small>

        </div>

        <div class="form-group">

            <label for="birthdate">Birth Date</label>

            <input
                type="date"
                id="birthdate"
                name="birthdate"
                max="<?php echo date('Y-m-d'); ?>"
                value="<?php echo htmlspecialchars($birthdate); ?>"
                placeholder="NIC eken automatically"
                readonly
                required>

        </div>

        <div class="form-group">

            <label for="age">Age</label>

            <input
                type="number"
                id="age"
                placeholder="Age will calculate automatically"
                value="<?php echo htmlspecialchars((string)$age); ?>"
                readonly>

        </div>

        <div class="form-group">

            <label for="address">Address</label>

            <textarea
                id="address"
                name="address"
                placeholder="Enter your address"
                required><?php echo htmlspecialchars($address); ?></textarea>

        </div>

        <div class="form-group">

            <label for="mobile">Mobile Number</label>

            <input
                type="tel"
                id="mobile"
                name="mobile"
                placeholder="07XXXXXXXX"
                maxlength="12"
                value="<?php echo htmlspecialchars($mobile); ?>"
                onkeyup="validateMobile()"
                required>

            <small id="mobileMessage"></small>

        </div>

        <div class="buttons">

            <button type="submit" class="submit-btn">
                Submit
            </button>

            <button type="button" class="clear-btn" onclick="clearForm()">
                Clear
            </button>

        </div>

    </form>


    <!-- OUTPUT SECTION (BELOW THE FORM) -->

    <?php if ($submitted): ?>

        <div class="result" id="result">

            <div class="success">
                ✓ Details submitted successfully!
            </div>

            <h3>📋 Personal Details Output</h3>

            <p>
                <strong>Full Name:</strong>
                <?php echo htmlspecialchars($name); ?>
            </p>

            <p>
                <strong>NIC Number:</strong>
                <?php echo htmlspecialchars($nic); ?>
            </p>

            <p>
                <strong>Birth Date:</strong>
                <?php echo htmlspecialchars($birthdate); ?>
            </p>

            <p>
                <strong>Age:</strong>
                <?php echo htmlspecialchars((string)$age); ?> years
            </p>

            <p>
                <strong>Address:</strong>
                <?php echo nl2br(htmlspecialchars($address)); ?>
            </p>

            <p>
                <strong>Mobile Number:</strong>
                <?php echo htmlspecialchars($mobile); ?>
            </p>

        </div>

    <?php endif; ?>

</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

// NIC KEYUP VALIDATION

const nicInput = document.getElementById("nic");
const nicMessage = document.getElementById("nicMessage");

function showNicMessage(text, color) {
    nicMessage.textContent = text;
    nicMessage.style.color = color;
}

// Birth date + gender decode karanawa NIC eken.
// Old NIC: YY + DDD (9 digits + V/X)    New NIC: YYYY + DDD (12 digits)
// DDD > 500 nam female (500 adu karanna one). February hamadama 29 dawas widihata gannawa.
function decodeNic(nic) {

    let year, dayCount;

    if (/^[0-9]{9}[VX]$/.test(nic)) {
        year = 1900 + parseInt(nic.substring(0, 2), 10);
        dayCount = parseInt(nic.substring(2, 5), 10);
    }
    else if (/^[0-9]{12}$/.test(nic)) {
        year = parseInt(nic.substring(0, 4), 10);
        dayCount = parseInt(nic.substring(4, 7), 10);
    }
    else {
        return null;
    }

    let gender = "Male";

    if (dayCount > 500) {
        gender = "Female";
        dayCount -= 500;
    }

    const isLeap = (year % 4 === 0 && year % 100 !== 0) || (year % 400 === 0);

    if (dayCount < 1 || dayCount > 366) {
        return null;
    }

    if (!isLeap) {
        if (dayCount === 60 || dayCount === 366) {
            return null;
        }
        if (dayCount > 60) {
            dayCount -= 1;
        }
    }

    const date = new Date(Date.UTC(year, 0, dayCount));

    const yyyy = date.getUTCFullYear();
    const mm = String(date.getUTCMonth() + 1).padStart(2, "0");
    const dd = String(date.getUTCDate()).padStart(2, "0");

    return {
        birthdate: yyyy + "-" + mm + "-" + dd,
        gender: gender
    };

}

nicInput.addEventListener("keyup", function () {

    this.value = this.value.toUpperCase();

    const nic = this.value.trim();

    const isOld = /^[0-9]{9}[VX]$/.test(nic);
    const isNew = /^[0-9]{12}$/.test(nic);

    if (nic === "") {
        showNicMessage("", "");
        birthdateInput.value = "";
        ageInput.value = "";
    }
    else if (isOld || isNew) {

        const info = decodeNic(nic);

        if (info === null) {
            showNicMessage("✗ Invalid NIC (birth date decode karanna ba)", "red");
            birthdateInput.value = "";
            ageInput.value = "";
        }
        else {
            birthdateInput.value = info.birthdate;
            calculateAge();

            // future date nam calculateAge eka birthdate eka clear karanawa
            if (birthdateInput.value === "") {
                showNicMessage("✗ Invalid NIC (birth date future ekak)", "red");
            }
            else {
                showNicMessage(
                    "✓ Valid " + (isOld ? "old" : "new") + " NIC format - " + info.gender,
                    "green"
                );
            }
        }

    }
    else if (/^[0-9]+$/.test(nic) && nic.length < 12) {
        if (nic.length === 9) {
            showNicMessage("9 digits entered. Add V or X (old NIC) or continue to 12 digits", "#d97706");
        } else {
            showNicMessage(nic.length + " digits entered... keep typing", "#6b7280");
        }
        birthdateInput.value = "";
        ageInput.value = "";
    }
    else {
        showNicMessage("✗ Invalid NIC format", "red");
        birthdateInput.value = "";
        ageInput.value = "";
    }

});


// MOBILE NUMBER KEYUP VALIDATION

function validateMobile() {

    let mobile = document.getElementById("mobile").value.trim();
    let message = document.getElementById("mobileMessage");
    let pattern = /^(?:\+94|0)7[0-9]{8}$/;

    if (mobile === "") {
        message.textContent = "";
        message.style.color = "";
    }
    else if (pattern.test(mobile)) {
        message.textContent = "✓ Valid mobile number format";
        message.style.color = "green";
    }
    else {
        message.textContent = "✗ Invalid mobile number";
        message.style.color = "red";
    }

}


// AUTOMATIC AGE CALCULATION

const birthdateInput = document.getElementById("birthdate");
const ageInput = document.getElementById("age");

function calculateAge() {

    if (birthdateInput.value === "") {
        ageInput.value = "";
        return;
    }

    const birthDate = new Date(birthdateInput.value + "T00:00:00");
    const today = new Date();

    if (birthDate > today) {
        ageInput.value = "";
        Swal.fire({
            icon: "warning",
            title: "Invalid Date",
            text: "Birth date cannot be in the future!",
            confirmButtonColor: "#2563eb"
        });
        birthdateInput.value = "";
        return;
    }

    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDifference = today.getMonth() - birthDate.getMonth();

    if (
        monthDifference < 0 ||
        (monthDifference === 0 && today.getDate() < birthDate.getDate())
    ) {
        age--;
    }

    ageInput.value = age;
}

birthdateInput.addEventListener("change", calculateAge);

if (birthdateInput.value !== "") {
    calculateAge();
}

// Reload wunama (PHP value ekak thiyenawanam) NIC message eka pennanna
// (birthdateInput / ageInput define kala passe run wenna one)
if (nicInput.value !== "") {
    nicInput.dispatchEvent(new Event("keyup"));
}


// CLEAR FORM AND OUTPUT

function clearForm() {

    Swal.fire({
        icon: "question",
        title: "Clear the form?",
        text: "All entered details and the output will be removed.",
        showCancelButton: true,
        confirmButtonText: "Yes, clear it",
        cancelButtonText: "Cancel",
        confirmButtonColor: "#ef4444",
        cancelButtonColor: "#6b7280"
    }).then(function (res) {
        if (res.isConfirmed) {
            doClear();
            Swal.fire({
                icon: "success",
                title: "Cleared!",
                timer: 1200,
                showConfirmButton: false
            });
        }
    });

}

function doClear() {

    document.querySelectorAll("#personalForm input, #personalForm textarea")
        .forEach(function (el) {
            el.value = "";
        });

    ageInput.value = "";

    document.getElementById("nicMessage").textContent = "";
    document.getElementById("mobileMessage").textContent = "";

    const result = document.getElementById("result");
    if (result) {
        result.style.display = "none";
    }

    const error = document.getElementById("errorBox");
    if (error) {
        error.style.display = "none";
    }

}


// SCROLL TO OUTPUT / ERROR AFTER SUBMIT

window.addEventListener("load", function () {

    const result = document.getElementById("result");
    const error = document.getElementById("errorBox");

    if (result) {
        result.scrollIntoView({ behavior: "smooth", block: "center" });
    } else if (error) {
        error.scrollIntoView({ behavior: "smooth", block: "center" });
    }

    <?php if ($submitted): ?>
    Swal.fire({
        icon: "success",
        title: "Submitted!",
        text: "Your details were submitted successfully.",
        confirmButtonColor: "#2563eb"
    });
    <?php elseif ($error != ""): ?>
    Swal.fire({
        icon: "error",
        title: "Oops...",
        text: <?php echo json_encode($error); ?>,
        confirmButtonColor: "#2563eb"
    });
    <?php endif; ?>

});

</script>

</body>
</html>