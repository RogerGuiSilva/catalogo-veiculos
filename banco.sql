CREATE DATABASE IF NOT EXISTS db_veiculos DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_veiculos;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE marcas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE veiculos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  modelo VARCHAR(120) NOT NULL,
  ano INT NOT NULL,
  preco DECIMAL(10,2) NOT NULL,
  quilometragem INT NOT NULL,
  cambio VARCHAR(30) NOT NULL,
  combustivel VARCHAR(30) NOT NULL,
  descricao TEXT,
  imagem VARCHAR(255),
  status ENUM('disponivel', 'vendido') DEFAULT 'disponivel',
  marca_id INT NOT NULL,
  usuario_id INT NOT NULL,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (marca_id) REFERENCES marcas(id),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

CREATE TABLE propostas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome_interessado VARCHAR(100) NOT NULL,
  telefone VARCHAR(20) NOT NULL,
  email VARCHAR(150),
  mensagem TEXT NOT NULL,
  veiculo_id INT NOT NULL,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (veiculo_id) REFERENCES veiculos(id) ON DELETE CASCADE
);

INSERT INTO usuarios (nome, email, senha) VALUES
('Roger', 'roger@gmail.com', '$2y$10$3.rSgBsWgkrU2jSi6W906u/xNoWm2IxyzmCyEDUC07zILR4iLnoHK'),
('Lucas', 'lucas@gmail.com', '$2y$10$3.rSgBsWgkrU2jSi6W906u/xNoWm2IxyzmCyEDUC07zILR4iLnoHK'),
('Ana', 'ana@gmail.com', '$2y$10$3.rSgBsWgkrU2jSi6W906u/xNoWm2IxyzmCyEDUC07zILR4iLnoHK'),
('Heloisa', 'heloisa@gmail.com','$2y$10$3.rSgBsWgkrU2jSi6W906u/xNoWm2IxyzmCyEDUC07zILR4iLnoHK');

INSERT INTO marcas (nome) VALUES
('Volkswagen'),
('Audi'),
('Dodge'),
('Nissan'),
('Acura'),
('Alfa Romeo'),
('Aston Martin'),
('Bentley'),
('BMW'),
('Bugatti'),
('Buick'),
('BYD'),
('Cadillac'),
('Caoa Chery'),
('Chevrolet'),
('Chrysler'),
('Citroën'),
('Dacia'),
('Ferrari'),
('Fiat'),
('Ford'),
('Geely'),
('GMC'),
('Great Wall / GWM'),
('Honda'),
('Hyundai'),
('Infiniti'),
('JAC Motors'),
('Jaguar'),
('Jeep'),
('Kia'),
('Koenigsegg'),
('Lamborghini'),
('Land Rover'),
('Lexus'),
('Lifan'),
('Lotus'),
('Maserati'),
('Mazda'),
('McLaren'),
('Mercedes-Benz'),
('Mini'),
('Mitsubishi'),
('Opel'),
('Pagani'),
('Peugeot'),
('Pontiac'),
('Porsche'),
('RAM'),
('Renault'),
('Rolls-Royce'),
('Saab'),
('Seat'),
('Skoda'),
('Smart'),
('SsangYong'),
('Subaru'),
('Suzuki'),
('Tesla'),
('Toyota'),
('Troller'),
('Volvo');

INSERT INTO veiculos (modelo, ano, preco, quilometragem, cambio, combustivel, descricao, imagem, status, marca_id, usuario_id) VALUES
('Passat', 1986, 25000.00, 150000, 'Manual', 'Gasolina', 'Passat Village 1986, carro tá top totalmente revisado e aprovado.', 'http://localhost/catalogo-veiculos/public/img/images.jpg', 'disponivel', 1, 1),
('RS6', 2023, 650000.00, 15000, 'Automático', 'Gasolina', 'Audi RS6 Avant V8 Biturbo, carro tá bem dizer 0, só teve 1 dono que era um senhor de idade', 'http://localhost/catalogo-veiculos/public/img/audi.jpg', 'disponivel', 2, 1),
('Charger', 1968, 450000.00, 50000, 'Manual', 'Gasolina', 'Dodge Charger R/T 1968 V8, carro foi interamente reformado motor novo e zerado', 'http://localhost/catalogo-veiculos/public/img/dodge.jpg', 'disponivel', 3, 1),
('Skyline R32', 1989, 280000.00, 100000, 'Manual', 'Gasolina', 'Nissan Skyline GT-R R32, Carro já documentado para o Brasil ', 'http://localhost/catalogo-veiculos/public/img/gtr.jpg', 'disponivel', 4, 1);

INSERT INTO propostas (nome_interessado, telefone, email, mensagem, veiculo_id) VALUES
('Roger', '19986255298', 'roger@gmail.com', 'Tenho interesse nessa maquina, ', 3),
('Lucas', '19964755214', 'lucas@gmail.com', 'Carro bom e novo, do jeito que eu gosto, posso ir ver quando ?', 2),
('Ana', '19923977452', 'ana@gmail.com', 'Meu sonho é ter um carro antigo, qual o valor dele ?', 1),
('Heloisa', '19914566789', 'heloisa@gmail.com', 'esse é o carro dos velozes e furisos ?', 4);