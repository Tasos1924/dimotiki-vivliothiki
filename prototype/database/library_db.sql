-- Import into the selected empty database using MariaDB or MySQL.
SET NAMES utf8mb4;

CREATE TABLE roles (
    role_id INT UNSIGNED NOT NULL PRIMARY KEY,
    role_name VARCHAR(30) NOT NULL UNIQUE,
    CHECK ((role_id = 1 AND role_name = 'member')
        OR (role_id = 2 AND role_name = 'librarian'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
    user_id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role_id INT UNSIGNED NOT NULL,
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles (role_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE books (
    book_id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    accession_no VARCHAR(30) NOT NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(150) NOT NULL,
    isbn VARCHAR(17) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reservations (
    reservation_id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    book_id INT UNSIGNED NOT NULL,
    reserved_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('reserved','loaned','cancelled','returned') NOT NULL DEFAULT 'reserved',
    closed_at DATETIME NULL,
    -- Only an open reservation occupies its copy's unique index entry.
    active_book_id INT UNSIGNED GENERATED ALWAYS AS
        (CASE WHEN closed_at IS NULL THEN book_id END) STORED,
    UNIQUE KEY uq_reservations_open_copy (active_book_id),
    CONSTRAINT fk_reservations_member FOREIGN KEY (user_id) REFERENCES users (user_id),
    CONSTRAINT fk_reservations_copy FOREIGN KEY (book_id) REFERENCES books (book_id),
    CHECK (closed_at IS NULL OR closed_at >= reserved_at),
    CHECK ((status IN ('reserved','loaned') AND closed_at IS NULL)
        OR (status IN ('cancelled','returned') AND closed_at IS NOT NULL))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE loans (
    loan_id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT UNSIGNED NOT NULL UNIQUE,
    librarian_id INT UNSIGNED NOT NULL,
    loaned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    due_at DATETIME NOT NULL,
    returned_at DATETIME NULL,
    CONSTRAINT fk_loans_reservation FOREIGN KEY (reservation_id) REFERENCES reservations (reservation_id),
    CONSTRAINT fk_loans_librarian FOREIGN KEY (librarian_id) REFERENCES users (user_id),
    CHECK (due_at >= loaned_at),
    CHECK (returned_at IS NULL OR returned_at >= loaned_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO roles (role_id, role_name) VALUES (1, 'member'), (2, 'librarian');

DELIMITER //

-- The role assigned at registration also identifies the user's part in the history.
CREATE TRIGGER users_keep_role BEFORE UPDATE ON users FOR EACH ROW
BEGIN
    IF OLD.role_id <> NEW.role_id THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'An account retains its registered role.';
    END IF;
END//

CREATE TRIGGER reservations_check_insert BEFORE INSERT ON reservations FOR EACH ROW
BEGIN
    DECLARE checked_copy INT UNSIGNED;
    DECLARE last_close DATETIME DEFAULT NULL;
    IF NOT EXISTS (SELECT 1 FROM users WHERE user_id = NEW.user_id AND role_id = 1) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Only a member can reserve a copy.';
    END IF;
    IF NEW.status <> 'reserved' OR NEW.closed_at IS NOT NULL OR NEW.reserved_at > CURRENT_TIMESTAMP THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'A new reservation must start open.';
    END IF;
    -- Read the latest committed history even if this transaction has an older snapshot.
    SELECT book_id INTO checked_copy FROM books WHERE book_id = NEW.book_id FOR UPDATE;
    SELECT MAX(closed_at) INTO last_close FROM reservations
        WHERE book_id = NEW.book_id LOCK IN SHARE MODE;
    IF NEW.reserved_at < last_close THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'A reservation cannot overlap earlier copy history.';
    END IF;
END//

-- Cancellation closes an unused reservation. Loan and return transitions follow the loan row.
CREATE TRIGGER reservations_check_update BEFORE UPDATE ON reservations FOR EACH ROW
BEGIN
    IF OLD.user_id <> NEW.user_id OR OLD.book_id <> NEW.book_id
       OR OLD.reservation_id <> NEW.reservation_id OR OLD.reserved_at <> NEW.reserved_at THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'A reservation retains its original details.';
    END IF;
    IF NEW.status <> OLD.status OR NOT (NEW.closed_at <=> OLD.closed_at) THEN
        IF OLD.status = 'reserved' AND NEW.status = 'cancelled' THEN
            IF NEW.closed_at IS NULL OR NEW.closed_at > CURRENT_TIMESTAMP THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'A cancellation needs its actual time.';
            END IF;
        ELSEIF OLD.status = 'reserved' AND NEW.status = 'loaned' THEN
            IF NOT EXISTS (SELECT 1 FROM loans WHERE reservation_id = OLD.reservation_id AND returned_at IS NULL) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'A matching loan is required.';
            END IF;
        ELSEIF OLD.status = 'loaned' AND NEW.status = 'returned' THEN
            IF NOT EXISTS (SELECT 1 FROM loans WHERE reservation_id = OLD.reservation_id AND returned_at = NEW.closed_at) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'A matching return is required.';
            END IF;
        ELSE
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid reservation transition.';
        END IF;
    END IF;
END//

CREATE TRIGGER loans_check_insert BEFORE INSERT ON loans FOR EACH ROW
BEGIN
    DECLARE reservation_status VARCHAR(12) DEFAULT NULL;
    DECLARE reserved_from DATETIME;
    -- This lock serialises a loan with cancellation of the same reservation.
    SELECT status, reserved_at INTO reservation_status, reserved_from
        FROM reservations WHERE reservation_id = NEW.reservation_id FOR UPDATE;
    IF reservation_status IS NULL OR reservation_status <> 'reserved' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'An open, unused reservation is required.';
    END IF;
    IF NOT EXISTS (SELECT 1 FROM users WHERE user_id = NEW.librarian_id AND role_id = 2) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Only a librarian can record a loan.';
    END IF;
    IF NEW.loaned_at < reserved_from OR NEW.loaned_at > CURRENT_TIMESTAMP OR NEW.returned_at IS NOT NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid start of loan.';
    END IF;
END//

CREATE TRIGGER loans_mark_reserved_copy AFTER INSERT ON loans FOR EACH ROW
BEGIN
    UPDATE reservations SET status = 'loaned' WHERE reservation_id = NEW.reservation_id;
END//

CREATE TRIGGER loans_check_update BEFORE UPDATE ON loans FOR EACH ROW
BEGIN
    IF NEW.loan_id <> OLD.loan_id OR NEW.reservation_id <> OLD.reservation_id
       OR NEW.librarian_id <> OLD.librarian_id OR NEW.loaned_at <> OLD.loaned_at THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'A loan retains its original details.';
    END IF;
    IF (OLD.returned_at IS NOT NULL AND
        (NOT (OLD.returned_at <=> NEW.returned_at) OR NEW.due_at <> OLD.due_at))
        OR NEW.returned_at > CURRENT_TIMESTAMP THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid change to the loan return.';
    END IF;
END//

CREATE TRIGGER loans_release_copy AFTER UPDATE ON loans FOR EACH ROW
BEGIN
    IF OLD.returned_at IS NULL AND NEW.returned_at IS NOT NULL THEN
        UPDATE reservations SET status = 'returned', closed_at = NEW.returned_at
            WHERE reservation_id = NEW.reservation_id;
    END IF;
END//

CREATE TRIGGER loans_keep_history BEFORE DELETE ON loans FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Loan records remain in the history.';
END//

DELIMITER ;
