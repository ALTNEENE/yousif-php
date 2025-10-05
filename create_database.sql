-- Create database for Hotel Management System
CREATE DATABASE IF NOT EXISTS hotel_app CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Use the database
USE hotel_app;

-- Import the schema
SOURCE schema.sql;
