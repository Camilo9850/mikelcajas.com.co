CREATE TABLE wompi_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    idpedido INT NOT NULL,
    transaction_id VARCHAR(100) NOT NULL,
    status VARCHAR(50) NOT NULL,
    amount INT NOT NULL,
    currency VARCHAR(10) NOT NULL,
    payment_method VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idpedido) REFERENCES pedidos(idpedido)
);
