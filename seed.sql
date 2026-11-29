USE pharmacy_portal_db;

START TRANSACTION;

INSERT INTO Users (userId, userName, contactInfo, userType) VALUES
    (1, 'demo_ava', 'ava@example.com', 'patient'),
    (2, 'demo_noah', 'noah@example.com', 'patient'),
    (3, 'demo_pharmacist', 'pharmacist@example.com', 'pharmacist');

INSERT INTO Medications (medicationId, medicationName, dosage, manufacturer, unitPrice) VALUES
    (1, 'Demo Medication A', '10 mg', 'Demo Labs', 2.50),
    (2, 'Demo Medication B', '20 mg', 'Demo Labs', 4.00),
    (3, 'Demo Medication C', '5 mg', 'Sample Pharma', 1.75);

INSERT INTO Prescriptions
    (prescriptionId, userId, medicationId, prescribedDate, dosageInstructions, quantity, refillCount)
VALUES
    (1, 1, 1, '2026-11-20', 'Fictional instructions for demo A', 30, 1),
    (2, 2, 2, '2026-11-21', 'Fictional instructions for demo B', 10, 0),
    (3, 1, 3, '2026-11-22', 'Fictional instructions for demo C', 15, 2);

INSERT INTO Inventory (medicationId, quantityAvailable) VALUES
    (1, 20),
    (2, 4),
    (3, 12);

INSERT INTO Sales (prescriptionId, saleDate, quantitySold, saleAmount) VALUES
    (1, '2026-11-23 09:00:00', 2, 5.00),
    (2, '2026-11-23 10:00:00', 1, 4.00),
    (3, '2026-11-24 11:00:00', 4, 7.00);

COMMIT;