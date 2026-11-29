<?php
/**
 * CIS 344 — Pharmacy Portal 2.0 (STUDENT STARTER)
 * Controller / routing layer. Complete the marked TODO actions.
 * The original project's templates are NOT included in these two PHP files.
 * Keep or create the referenced templates as part of your implementation.
 */
require_once __DIR__ . '/PharmacyDatabase.php';

class PharmacyPortal
{
    private PharmacyDatabase $db;

    public function __construct()
    {
        $this->db = new PharmacyDatabase();
    }

    public function handleRequest(): void
    {
        $action = $_GET['action'] ?? 'home';
        try {
            switch ($action) {
                case 'addPrescription':
                    $this->addPrescription();
                    break;
                case 'viewPrescription':
                    $this->viewPrescriptions();
                    break;
                case 'viewInventory':
                    $this->viewInventory();
                    break;
                case 'addUser':
                    $this->addUser();
                    break;
                case 'patientHistory':
                    $this->patientHistory();
                    break;
                case 'lowStock':
                    $this->lowStock();
                    break;
                case 'processSale':
                    $this->processSale();
                    break;
                default:
                    $this->home();
            }
        } catch (Throwable $error) {
            // Starter-only error handler. Students should avoid displaying
            // sensitive DB details in production and implement user-friendly errors.
            http_response_code(500);
            error_log($error->getMessage());
            echo 'Unable to complete the request. Check the application log.';
        }
    }

    /** WORKING EXAMPLE: include the homepage template. */
    private function home(): void
    {
        include __DIR__ . '/templates/home.php';
    }

    /** WORKING EXAMPLE: call a DB method and pass rows to a template. */
    private function viewPrescriptions(): void
    {
        $prescriptions = $this->db->getAllPrescriptions();
        include __DIR__ . '/templates/viewPrescription.php';
    }

    /** PARTIAL EXAMPLE: validation + routing provided; DB insert is student work. */
    private function addPrescription(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            include __DIR__ . '/templates/addPrescription.php';
            return;
        }

        $patientUserName = trim((string) ($_POST['patient_username'] ?? ''));
        $medicationId = filter_var($_POST['medication_id'] ?? null, FILTER_VALIDATE_INT);
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        $instructions = trim((string) ($_POST['dosage_instructions'] ?? ''));

        if ($patientUserName === '' || $medicationId === false || $medicationId < 1
            || $quantity === false || $quantity < 1) {
            http_response_code(400);
            echo 'Provide a patient username, valid medication ID, and positive quantity.';
            return;
        }

      try {
    $this->db->addPrescription($patientUserName, $medicationId, $instructions, $quantity);
} catch (InvalidArgumentException $error) {
    http_response_code(400);
    echo htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8');
    echo '<p><a href="index.php?action=addPrescription">Back to Add Prescription</a></p>';
    return;
}
       
    header('Location: index.php?action=viewPrescription', true, 303);
    exit;
exit;
    }

    /** STUDENT TASK: finish each route and create the corresponding template. */
   private function viewInventory(): void
{
    $inventory = $this->db->medicationInventory();
    include __DIR__ . '/templates/viewInventory.php';
}

   private function addUser(): void
{
    $error = '';
    $created = ($_GET['created'] ?? '') === '1';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $userName = $_POST['user_name'] ?? '';
        $contactInfo = $_POST['contact_info'] ?? '';
        $userType = $_POST['user_type'] ?? '';
        $created = false;

        try {
            if (!is_string($userName) || !is_string($contactInfo) || !is_string($userType)) {
                throw new InvalidArgumentException('Enter valid user details.');
            }

            $this->db->addUser($userName, $contactInfo, $userType);
            header('Location: index.php?action=addUser&created=1', true, 303);
            exit;
        } catch (InvalidArgumentException $exception) {
            http_response_code(400);
            $error = $exception->getMessage();
        }
    }

    include __DIR__ . '/templates/addUser.php';
}

  private function patientHistory(): void
{
    $patientId = null;
    $history = [];
    $error = '';

    if (isset($_GET['patientId'])) {
        $patientId = filter_var(
            $_GET['patientId'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 2147483647]]
        );

        if ($patientId === false) {
            $error = 'Enter a valid positive patient ID.';
        } else {
            $history = $this->db->getPatientPrescriptionHistory($patientId);
        }
    }

    include __DIR__ . '/templates/patientHistory.php';
}

 private function lowStock(): void
{
    $threshold = filter_var(
        $_GET['threshold'] ?? 5,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0, 'max_range' => 2147483647]]
    );

    $error = '';
    $lowStock = [];

    if ($threshold === false) {
        $error = 'Enter a whole number from 0 to 2147483647.';
    } else {
        $lowStock = $this->db->getLowStockMedications($threshold);
    }

    include __DIR__ . '/templates/lowStock.php';
}

   private function processSale(): void
{
    $error = '';
    $saleCompleted = ($_GET['completed'] ?? '') === '1';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $saleCompleted = false;
        $integerOptions = ['options' => ['min_range' => 1, 'max_range' => 2147483647]];
        $prescriptionId = filter_var(
            $_POST['prescription_id'] ?? '',
            FILTER_VALIDATE_INT,
            $integerOptions
        );
        $quantitySold = filter_var(
            $_POST['quantity_sold'] ?? '',
            FILTER_VALIDATE_INT,
            $integerOptions
        );

        if ($prescriptionId === false || $quantitySold === false) {
            http_response_code(400);
            $error = 'Enter a valid positive prescription ID and quantity.';
        } else {
            try {
                $this->db->processSale($prescriptionId, $quantitySold);
                header('Location: index.php?action=processSale&completed=1', true, 303);
                exit;
            } catch (InvalidArgumentException $exception) {
                http_response_code(400);
                $error = $exception->getMessage();
            }
        }
    }

    include __DIR__ . '/templates/processSale.php';
}
}

$portal = new PharmacyPortal();
$portal->handleRequest();
