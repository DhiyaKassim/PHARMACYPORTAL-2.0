<?php
/**
 * CIS 344 — Pharmacy Portal 2.0 (STUDENT STARTER)
 * Database access layer. Complete the marked TODO methods.
 * Expected tables: Users, Medications, Prescriptions, Inventory, Sales.
 * Expected view: MedicationInventoryView.
 * Uses the schema from the project handout; no real patient information.
 */
class PharmacyDatabase
{
    private mysqli $connection;

    public function __construct()
    {
        // Set these environment variables, or replace the defaults locally.
        // Never commit real credentials to a public repository.
        $host = getenv('PHARMACY_DB_HOST') ?: 'localhost';
        $port = (int) (getenv('PHARMACY_DB_PORT') ?: 3307);
        $name = getenv('PHARMACY_DB_NAME') ?: 'pharmacy_portal_db';
        $user = getenv('PHARMACY_DB_USER') ?: 'root';
        $password = getenv('PHARMACY_DB_PASSWORD') ?: '';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->connection = new mysqli($host, $user, $password, $name, $port);
        $this->connection->set_charset('utf8mb4');
    }

    /** WORKING EXAMPLE: retrieve prescriptions and medication names with a JOIN. */
    public function getAllPrescriptions(): array
    {
        $sql = 'SELECT p.prescriptionId, p.userId, p.medicationId,
                       m.medicationName, p.prescribedDate,
                       p.dosageInstructions, p.quantity, p.refillCount
                FROM Prescriptions AS p
                INNER JOIN Medications AS m ON m.medicationId = p.medicationId
                ORDER BY p.prescribedDate DESC';
        return $this->connection->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    /** WORKING EXAMPLE: look up a patient safely using a prepared statement. */
    public function findPatientByUsername(string $userName): ?array
    {
        $stmt = $this->connection->prepare(
            "SELECT userId, userName, contactInfo, userType
             FROM Users WHERE userName = ? AND userType = 'patient'"
        );
        $stmt->bind_param('s', $userName);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    /** STUDENT TASK 1: complete prescription creation. */
   public function addPrescription(
    string $patientUserName,
    int $medicationId,
    string $dosageInstructions,
    int $quantity
): int {
    if ($medicationId < 1 || $medicationId > 2147483647) {
        throw new InvalidArgumentException('Enter a valid medication ID.');
    }

    if ($quantity < 1 || $quantity > 2147483647) {
        throw new InvalidArgumentException('Enter a valid positive quantity.');
    }

    $patient = $this->findPatientByUsername(trim($patientUserName));
    if ($patient === null) {
        throw new InvalidArgumentException('Patient username not found.');
    }

    $check = $this->connection->prepare(
        'SELECT medicationId FROM Medications WHERE medicationId = ?'
    );
    $check->bind_param('i', $medicationId);
    $check->execute();
    $medication = $check->get_result()->fetch_assoc();
    $check->close();

    if ($medication === null) {
        throw new InvalidArgumentException('Medication ID not found.');
    }

    $patientId = (int) $patient['userId'];
    $stmt = $this->connection->prepare(
        'INSERT INTO Prescriptions
            (userId, medicationId, prescribedDate, dosageInstructions, quantity, refillCount)
         VALUES (?, ?, CURRENT_DATE(), ?, ?, 0)'
    );
    $stmt->bind_param('iisi', $patientId, $medicationId, $dosageInstructions, $quantity);
    $stmt->execute();
    $prescriptionId = (int) $stmt->insert_id;
    $stmt->close();

    return $prescriptionId;
}

    /** STUDENT TASK 2: add a user, validating the user type and duplicates. */
    public function addUser(string $userName, string $contactInfo, string $userType): int
{
    $userName = trim($userName);
    $contactInfo = trim($contactInfo);

    if ($userName === '' || mb_strlen($userName) > 100) {
        throw new InvalidArgumentException('Enter a username of 1 to 100 characters.');
    }

    if ($contactInfo === '' || mb_strlen($contactInfo) > 255) {
        throw new InvalidArgumentException('Enter contact information of 1 to 255 characters.');
    }

    if (!in_array($userType, ['patient', 'pharmacist'], true)) {
        throw new InvalidArgumentException('Choose Patient or Pharmacist.');
    }

    $stmt = $this->connection->prepare(
        'INSERT INTO Users (userName, contactInfo, userType) VALUES (?, ?, ?)'
    );

    try {
        $stmt->bind_param('sss', $userName, $contactInfo, $userType);
        $stmt->execute();
        return (int) $stmt->insert_id;
    } catch (mysqli_sql_exception $error) {
        if ($error->getCode() === 1062) {
            throw new InvalidArgumentException('Username already exists.');
        }
        throw $error;
    } finally {
        $stmt->close();
    }
}

public function medicationInventory(): array
{
    $sql = 'SELECT medicationId, medicationName, dosage,
                   manufacturer, quantityAvailable
            FROM MedicationInventoryView
            ORDER BY medicationId';

    return $this->connection->query($sql)->fetch_all(MYSQLI_ASSOC);
}

    /** STUDENT TASK 4: patient-specific prescription history using JOINs. */
   public function getPatientPrescriptionHistory(int $patientId): array
{
    $stmt = $this->connection->prepare(
        "SELECT p.prescriptionId, m.medicationName, p.prescribedDate,
                p.dosageInstructions, p.quantity, p.refillCount
         FROM Prescriptions AS p
         JOIN Users AS u ON u.userId = p.userId
         JOIN Medications AS m ON m.medicationId = p.medicationId
         WHERE u.userId = ? AND u.userType = 'patient'
         ORDER BY p.prescribedDate DESC, p.prescriptionId DESC"
    );
    $stmt->bind_param('i', $patientId);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $rows;
}

    /** STUDENT TASK 5: low-stock report with a configurable threshold. */
  public function getLowStockMedications(int $threshold): array
{
    if ($threshold < 0) {
        throw new InvalidArgumentException('Threshold must be zero or greater.');
    }

    $stmt = $this->connection->prepare(
        'SELECT m.medicationName, m.dosage, i.quantityAvailable
         FROM Medications AS m
         JOIN Inventory AS i ON i.medicationId = m.medicationId
         WHERE i.quantityAvailable <= ?
         ORDER BY i.quantityAvailable, m.medicationName'
    );
    $stmt->bind_param('i', $threshold);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $rows;
}

    /** STUDENT TASK 6: call a transactional MySQL ProcessSale procedure. */
 public function processSale(int $prescriptionId, int $quantitySold): void
{
    if ($prescriptionId < 1 || $quantitySold < 1) {
        throw new InvalidArgumentException('Enter a positive prescription ID and quantity.');
    }

    $stmt = $this->connection->prepare('CALL ProcessSale(?, ?)');

    try {
        $stmt->bind_param('ii', $prescriptionId, $quantitySold);
        $stmt->execute();
    } catch (mysqli_sql_exception $error) {
        $messages = [
            'Insufficient stock' => 'Insufficient stock. No sale was recorded.',
            'Prescription not found' => 'Prescription ID not found.',
            'Quantity must be positive' => 'Quantity must be positive.',
        ];

        if ($error->getSqlState() === '45000' && isset($messages[$error->getMessage()])) {
            throw new InvalidArgumentException($messages[$error->getMessage()]);
        }

        throw $error;
    } finally {
        $stmt->close();
    }
}
}
