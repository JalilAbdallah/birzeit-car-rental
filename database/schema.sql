
CREATE DATABASE IF NOT EXISTS bcas;
USE bcas;

CREATE TABLE User (
    UserID BIGINT PRIMARY KEY,
    Username VARCHAR(13) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL,
    Name VARCHAR(100) NOT NULL,
    Address VARCHAR(100),
    DateOfBirth DATE NOT NULL,
    IDNumber VARCHAR(20) NOT NULL,
    Email VARCHAR(100) NOT NULL ,
    Telephone VARCHAR(20),
    CreditCardNumber VARCHAR(16) NOT NULL,
    CreditCardExpiry DATE NOT NULL,
    CreditCardName VARCHAR(100) NOT NULL,
    CreditCardBank VARCHAR(100) NOT NULL,
    IsManager BOOLEAN DEFAULT FALSE
);

CREATE TABLE Car (
    CarID BIGINT PRIMARY KEY,
    CarModel VARCHAR(255) NOT NULL,
    CarMake ENUM('BMW', 'VW', 'Volvo', 'Toyota', 'Honda', 'Ford', 'Chevrolet', 'Nissan', 'Hyundai', 'Mercedes') NOT NULL,
    CarType ENUM('Van', 'Mini-Van', 'State', 'Sedan', 'SUV', 'Truck') NOT NULL,
    RegistrationYear YEAR NOT NULL,
    Description TEXT NOT NULL,
    PricePerDay DECIMAL(10, 2) NOT NULL,
    CapacityPeople INT NOT NULL,
    CapacitySuitcases INT NOT NULL,
    Color VARCHAR(50) NOT NULL,
    FuelType ENUM('Petrol', 'Diesel', 'Electric', 'Hybrid') NOT NULL,
    AverageConsumption DECIMAL(5, 2) NOT NULL,
    Horsepower INT NOT NULL,
    Length DECIMAL(5, 2) NOT NULL,
    Width DECIMAL(5, 2) NOT NULL,
    GearType ENUM('Manual', 'Automatic') NOT NULL,
    PlateNumber VARCHAR(20) NOT NULL UNIQUE,
    Conditions TEXT,
    Status ENUM('Available', 'Rented', 'Returning', 'Damaged', 'InRepair') DEFAULT 'Available'
);

CREATE TABLE Location (
    LocationID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(255) NOT NULL,
    AddressPropertyNumber VARCHAR(255) NOT NULL,
    AddressStreetName VARCHAR(255) NOT NULL,
    City VARCHAR(255) NOT NULL,
    PostalCode VARCHAR(10) NOT NULL,
    Country VARCHAR(255) NOT NULL,
    Telephone VARCHAR(20) NOT NULL
);

CREATE TABLE Rental (
    RentalID BIGINT PRIMARY KEY,
    UserID BIGINT NOT NULL,
    CarID BIGINT NOT NULL,
    PickUpDateTime DATETIME NOT NULL,
    ReturnDateTime DATETIME NOT NULL,
    PickUpLocationID INT NOT NULL,
    ReturnLocationID INT NOT NULL,
    Insurance BOOLEAN DEFAULT FALSE,
    BabySeat BOOLEAN DEFAULT FALSE,
    TotalAmount DECIMAL(10, 2) NOT NULL,
    PaymentStatus ENUM('Pending', 'Completed') DEFAULT 'Pending',
    RentalStatus ENUM('Future', 'Current', 'Past') DEFAULT 'Current',
    FOREIGN KEY (UserID) REFERENCES User(UserID),
    FOREIGN KEY (CarID) REFERENCES Car(CarID),
    FOREIGN KEY (PickUpLocationID) REFERENCES Location(LocationID),
    FOREIGN KEY (ReturnLocationID) REFERENCES Location(LocationID)
);

INSERT INTO User (UserID, Username, Password, Name, Address, DateOfBirth, IDNumber, Email, Telephone, CreditCardNumber, CreditCardExpiry, CreditCardName, CreditCardBank, IsManager)
VALUES (1234567890, 'customer1', 'password123', 'Jane Smith', '456 Elm St', '1990-02-02', 'ID67890', 'customer1@example.com', '555-1234', '9876987698769876', '2026-11-30', 'Jane Smith', 'AnotherBank', FALSE);

INSERT INTO User (UserID, Username, Password, Name, Address, DateOfBirth, IDNumber, Email, Telephone, CreditCardNumber, CreditCardExpiry, CreditCardName, CreditCardBank, IsManager)
VALUES (2123456789, 'manager1', 'password123', 'John Doe', '123 Main St', '1980-01-01', 'ID12345', 'manager1@example.com', '555-5555', '1234123412341234', '2025-12-31', 'John Doe', 'BankName', TRUE);

INSERT INTO Location (Name, AddressPropertyNumber, AddressStreetName, City, PostalCode, Country, Telephone)
VALUES ('Main Office', '123', 'Main St', 'Birzeit', '12345', 'Palestine', '555-5555'),
       ('Branch Office', '456', 'Elm St', 'Ramallah', '67890', 'Palestine', '555-6789');
