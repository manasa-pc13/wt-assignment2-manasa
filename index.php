<?php

$fields = [
    "full_name", "email", "phone", "dob",
    "gender", "course", "qualification",
    "address", "message"
];

$data = [];

foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? "");
}

$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Full name
    if ($data["full_name"] === "") {
        $errors[] = "Full name is required.";
    }

    // Gmail validation
    if (
        !filter_var($data["email"], FILTER_VALIDATE_EMAIL) ||
        !preg_match('/@gmail\.com$/i', $data["email"])
    ) {
        $errors[] = "Please enter a valid Gmail address.";
    }

    // International phone validation
 if (!preg_match('/^[6-9][0-9]{9}$/', $data["phone"])) {
           $errors[] = "Enter a valid 10-digit Indian mobile number.";
        }

    // Date of birth
    if ($data["dob"] === "") {
        $errors[] = "Date of birth is required.";
    }

    // Gender
    if ($data["gender"] === "") {
        $errors[] = "Select your gender.";
    }

    // Course
    if ($data["course"] === "") {
        $errors[] = "Select a course.";
    }

    // Qualification
    if ($data["qualification"] === "") {
        $errors[] = "Enter your highest qualification.";
    }

    // Address
    if ($data["address"] === "") {
        $errors[] = "Enter your address.";
    }

    // Agreement
    if (empty($_POST["agree"])) {
        $errors[] = "Please confirm your information.";
    }

    if (empty($errors)) {
        $success = true;
    }
}

function h($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Online Registration </title>

    <link rel="stylesheet" href="assets/style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

<header class="topbar">
    <a class="brand" href="index.php">
        <span>✦</span> Online Registration
    </a>
    <small>Programming Assignment 2</small>
</header>

<main class="layout">

    <section class="intro">

        <p class="eyebrow">WELCOME · APPLY ONLINE</p>

        

     
       

        <div class="pills">
            <span>✓ Easy application</span>
            <span>✓ Instant confirmation</span>
         
        </div>

        <div class="note">
            <b>✧</b>
            <div>
                <strong>Take your time</strong>
                <small>Fields marked * are required.</small>
            </div>
        </div>

    </section>

    <section class="panel">

        <?php if ($success): ?>

            <div class="success">

                <div class="check">✓</div>

                <p class="eyebrow">SUBMISSION SUCCESSFUL</p>

                <h2>Thank you, <?= h($data["full_name"]) ?>!</h2>

                <p>
                    Your application details have been received.
                    Please review your information.
                </p>

            </div>

            <div class="summary">

                <div class="summary-head">

                    <div>
                        <p class="eyebrow">APPLICATION SUMMARY</p>
                        <h3>Registration details</h3>
                    </div>

                    <span class="status">Submitted</span>

                </div>

                <dl>

                    <?php
                    $labels = [
                        "full_name" => "Full name",
                        "email" => "Email address",
                        "phone" => "Phone number",
                        "dob" => "Date of birth",
                        "gender" => "Gender",
                        "course" => "Course applying for",
                        "qualification" => "Highest qualification",
                        "address" => "Address",
                        "message" => "Additional information"
                    ];
                    ?>

                    <?php foreach ($labels as $key => $label): ?>

                        <?php if ($data[$key] !== ""): ?>

                            <div class="<?= in_array($key, ["address", "message"]) ? "wide" : "" ?>">

                                <dt><?= h($label) ?></dt>

                                <dd><?= nl2br(h($data[$key])) ?></dd>

                            </div>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </dl>

                <div class="actions">

                    <button class="btn primary" onclick="window.print()">
                        Print / Save as PDF
                    </button>

                    <a class="btn light" href="index.php">
                        Submit another response
                    </a>

                </div>

            </div>

        <?php else: ?>

            <div class="heading">

                <p class="eyebrow">APPLICATION FORM</p>

                <h2>Personal information</h2>

                <p>
                    Enter your details accurately to complete
                    your registration.
                </p>

            </div>

            <?php if ($errors): ?>

                <div class="errors">

                    <b>Please correct these details:</b>

                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= h($error) ?></li>
                        <?php endforeach; ?>
                    </ul>

                </div>

            <?php endif; ?>

            <form id="registrationForm" method="POST" action="index.php" novalidate>

                <div class="fields">

                    <div class="field full">

                        <label for="full_name">Full name *</label>

                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            required
                            value="<?= h($data["full_name"]) ?>"
                            placeholder="Enter your full name"
                        >

                    </div>

                    <div class="field">

                        <label for="email">Email address *</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            required
                            value="<?= h($data["email"]) ?>"
                            placeholder="name@gmail.com"
                        >

                    </div>

                    <div class="field">

                        <label for="phone">Phone number *</label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            required
                            value="<?= h($data["phone"]) ?>"
                            placeholder="+1 202 555 0123"
                        >

                    </div>

                    <div class="field">

                        <label for="dob">Date of birth *</label>

                        <input
                            type="date"
                            id="dob"
                            name="dob"
                            required
                            value="<?= h($data["dob"]) ?>"
                        >

                    </div>

                    <div class="field">

                        <label for="gender">Gender *</label>

                        <select id="gender" name="gender" required>

                            <option value="">Select gender</option>

                            <?php foreach (["Female", "Male", "Other", "Prefer not to say"] as $v): ?>

                                <option value="<?= h($v) ?>"
                                    <?= $data["gender"] === $v ? "selected" : "" ?>>
                                    <?= h($v) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="field">

                        <label for="course">Course applying for *</label>

                        <select id="course" name="course" required>

                            <option value="">Choose a course</option>

                            <?php foreach ([
                                "Computer Science",
                                "Information Science",
                                "Electronics and Communication",
                                "Business Administration",
                                "Other"
                            ] as $v): ?>

                                <option value="<?= h($v) ?>"
                                    <?= $data["course"] === $v ? "selected" : "" ?>>
                                    <?= h($v) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="field">

                        <label for="qualification">Highest qualification *</label>

                        <input
                            type="text"
                            id="qualification"
                            name="qualification"
                            required
                            value="<?= h($data["qualification"]) ?>"
                            placeholder="e.g. PUC / 12th / Diploma"
                        >

                    </div>

                    <div class="field full">

                        <label for="address">Address *</label>

                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            required
                            placeholder="Enter your complete address"
                        ><?= h($data["address"]) ?></textarea>

                    </div>

                    <div class="field full">

                        <label for="message">
                            Additional information
                            <small>(optional)</small>
                        </label>

                        <textarea
                            id="message"
                            name="message"
                            rows="2"
                            placeholder="Anything else you would like us to know?"
                        ><?= h($data["message"]) ?></textarea>

                    </div>

                </div>

                <label class="consent">

                    <input type="checkbox" id="agree" name="agree" value="1" required>

                    I confirm that the information provided above is correct.

                </label>

                <p class="client-error" id="clientError" aria-live="polite"></p>

                <button class="btn primary submit" type="submit">
                    Submit application <span>↗️</span>
                </button>

                <p class="privacy">
                    Demo assignment: submitted details are displayed
                    but are not saved to a database.
                </p>

            </form>

        <?php endif; ?>

    </section>

</main>

<footer>
    Created for Programming Assignment 2 · HTML · CSS · JavaScript · jQuery · PHP
</footer>

<script src="assets/script.js"></script>

</body>
</html>