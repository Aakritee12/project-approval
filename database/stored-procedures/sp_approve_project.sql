DELIMITER $$

CREATE PROCEDURE sp_approve_project(
    IN  p_project_id  INT,
    IN  p_admin_id    INT,
    OUT p_status      VARCHAR(20)
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET p_status = 'error';
    END;

    START TRANSACTION;

    UPDATE projects
    SET
        status      = 'approved',
        approved_by = p_admin_id,
        approved_at = NOW(),
        updated_at  = NOW()
    WHERE id = p_project_id
      AND status = 'pending';

    INSERT INTO approvals (project_id, admin_id, action, created_at, updated_at)
    VALUES (p_project_id, p_admin_id, 'approved', NOW(), NOW());

    INSERT INTO audit_logs (user_id, action, project_id, description, created_at, updated_at)
    VALUES (
        p_admin_id,
        'project_approved',
        p_project_id,
        CONCAT('Project #', p_project_id, ' approved by admin #', p_admin_id),
        NOW(),
        NOW()
    );

    COMMIT;
    SET p_status = 'success';
END $$

DELIMITER ;
