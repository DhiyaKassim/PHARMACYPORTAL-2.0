USE pharmacy_portal_db;

CREATE OR REPLACE VIEW MedicationInventoryView AS
SELECT m.medicationId,
       m.medicationName,
       m.dosage,
       m.manufacturer,
       i.quantityAvailable
FROM Medications AS m
JOIN Inventory AS i ON i.medicationId = m.medicationId;

CREATE OR REPLACE VIEW PatientPrescriptionSummaryView AS
SELECT u.userName,
       m.medicationName,
       p.prescribedDate,
       p.quantity,
       p.refillCount
FROM Prescriptions AS p
JOIN Users AS u ON u.userId = p.userId
JOIN Medications AS m ON m.medicationId = p.medicationId
WHERE u.userType = 'patient';

DROP TRIGGER IF EXISTS PreventNegativeInventory;

DELIMITER $$

CREATE TRIGGER PreventNegativeInventory
BEFORE UPDATE ON Inventory
FOR EACH ROW
BEGIN
    IF NEW.quantityAvailable < 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Inventory cannot be negative';
    END IF;
END$$

DELIMITER ;