CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_space_id INT NOT NULL,
    buyer_id INT NOT NULL,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    FOREIGN KEY (ad_space_id) REFERENCES ad_spaces(id),
    FOREIGN KEY (buyer_id) REFERENCES users(id)
);