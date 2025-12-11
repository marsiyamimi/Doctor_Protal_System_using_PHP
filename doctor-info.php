<?php
// php/doctor-info.php

if(isset($_GET['doctor'])) {
    $doctor_id = $_GET['doctor'];

    // Example doctor profiles
    $doctors = [
        1 => [
            'name' => 'Dr. John Doe',
            'specialty' => 'Cardiology',
            'bio' => 'Dr. John Doe is a highly skilled cardiologist with over 15 years of experience.',
            'contact' => 'email@example.com',
            'image' => 'doctor1.jpg'
        ],
        2 => [
            'name' => 'Dr. Jane Smith',
            'specialty' => 'Dermatology',
            'bio' => 'Dr. Jane Smith specializes in treating skin disorders and cosmetic procedures.',
            'contact' => 'email2@example.com',
            'image' => 'doctor2.jpg'
        ]
    ];

    // Check if doctor exists
    if(array_key_exists($doctor_id, $doctors)) {
        $doctor = $doctors[$doctor_id];
    } else {
        echo "Doctor not found!";
        exit;
    }
} else {
    echo "No doctor selected!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $doctor['name']; ?> - Doctor Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><?php echo $doctor['name']; ?>'s Profile</h1>
    </header>
    <main>
        <section class="doctor-profile">
            <img src="images/<?php echo $doctor['image']; ?>" alt="Doctor Image">
            <h2><?php echo $doctor['name']; ?></h2>
            <p><strong>Specialty:</strong> <?php echo $doctor['specialty']; ?></p>
            <p><strong>Bio:</strong> <?php echo $doctor['bio']; ?></p>
            <p><strong>Contact:</strong> <?php echo $doctor['contact']; ?></p>
        </section>
    </main>
    <footer>
        <p>&copy; 2025 Doctor's Portal. All Rights Reserved.</p>
    </footer>
</body>
</html>
