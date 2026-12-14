<?php
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $center_name = $_POST['center_name'] ?? '';
    $country_id = $_POST['country_id'] ?? '';
    $city = $_POST['city'] ?? '';
    $contact_person = $_POST['contact_person'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';

    if ($center_name && $country_id && $city) {
        $stmt = $pdo->prepare("INSERT INTO center_requests (center_name, country_id, city, contact_person, email, phone) VALUES (:center_name, :country_id, :city, :contact_person, :email, :phone)");
        $stmt->execute([
            ':center_name' => $center_name,
            ':country_id' => $country_id,
            ':city' => $city,
            ':contact_person' => $contact_person,
            ':email' => $email,
            ':phone' => $phone
        ]);
        $submitted = true;
    }
}

$countries = $pdo->query("SELECT id, name FROM countries ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="assets/img/wafid-gamca-favicon.png">
    <meta charset="UTF-8">
    <title>Appointment Slips Request</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="bg-white p-4 rounded-4 shadow-sm">
                <h1 class="mb-3 text-center">Appointment Slips</h1>
                <p class="text-muted small text-center mb-4">
                    Medical centers that wish to issue GAMCA appointment slips are requested to submit their details here.
                </p>
                <?php if (!empty($submitted)): ?>
                    <div class="alert alert-success">
                        Request received. Team will contact with you.
                    </div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Center Name</label>
                        <input type="text" name="center_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Country</label>
                        <select name="country_id" class="form-select" required>
                            <option value="">Select Country</option>
                            <?php foreach ($countries as $c): ?>
                                <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Person</label>
                        <input type="text" name="contact_person" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <button class="btn btn-primary w-100">Submit Request</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
