USE pharmacy_portal_db;

DELIMITER $$

CREATE PROCEDURE ProcessSale(
    IN p_prescriptionId INT,
    IN p_quantitySold INT
)
BEGIN
    DECLARE v_medicationId INT DEFAULT NULL;
    DECLARE v_stock INT DEFAULT NULL;
    DECLARE v_unitPrice DECIMAL(10, 2);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    IF p_quantitySold IS NULL OR p_quantitySold <= 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Quantity must be positive';
    END IF;

    SELECT p.medicationId, m.unitPrice
    INTO v_medicationId, v_unitPrice
    FROM Prescriptions AS p
    JOIN Medications AS m ON m.medicationId = p.medicationId
    WHERE p.prescriptionId = p_prescriptionId
    FOR UPDATE;

    IF v_medicationId IS NULL THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Prescription not found';
    END IF;

    SELECT quantityAvailable
    INTO v_stock
    FROM Inventory
    WHERE medicationId = v_medicationId
    FOR UPDATE;

    IF v_stock IS NULL OR v_stock < p_quantitySold THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Insufficient stock';
    END IF;

    INSERT INTO Sales (prescriptionId, quantitySold, saleAmount)
    VALUES (p_prescriptionId, p_quantitySold, p_quantitySold * v_unitPrice);

    UPDATE Inventory
    SET quantityAvailable = quantityAvailable - p_quantitySold
    WHERE medicationId = v_medicationId;

    COMMIT;
END$$

CREATE PROCEDURE AddOrUpdateUser(
    IN p_userId INT,
    IN p_userName VARCHAR(100),
    IN p_contactInfo VARCHAR(255),
    IN p_userType VARCHAR(20)
)
BEGIN
    DECLARE EXIT HANDLER FOR 1062
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Username already exists';

    IF p_userName IS NULL OR TRIM(p_userName) = '' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Username is required';
    END IF;

    IF p_userType IS NULL OR p_userType NOT IN ('patient', 'pharmacist') THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Invalid user type';
    END IF;

    IF p_userId IS NULL THEN
        INSERT INTO Users (userName, contactInfo, userType)
        VALUES (TRIM(p_userName), p_contactInfo, p_userType);
    ELSE
        IF NOT EXISTS (SELECT 1 FROM Users WHERE userId = p_userId) THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'User not found';
        END IF;

        UPDATE Users
        SET userName = TRIM(p_userName),
            contactInfo = p_contactInfo,
            userType = p_userType
        WHERE userId = p_userId;
    END IF;
END$$

DELIMITER ;