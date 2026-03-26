-- EcoAlert Africa — Database Schema
-- Run this once to set up the database.

CREATE DATABASE IF NOT EXISTS ecoalert CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecoalert;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,  -- bcrypt hashed
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Saved locations per user
CREATE TABLE IF NOT EXISTS saved_locations (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT          NOT NULL,
    city_name  VARCHAR(100) NOT NULL,
    lat        DECIMAL(9,6) NOT NULL,
    lng        DECIMAL(9,6) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- AQI cache (reduce API calls)
CREATE TABLE IF NOT EXISTS aqi_cache (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    city_name  VARCHAR(100) NOT NULL UNIQUE,
    lat        DECIMAL(9,6),
    lng        DECIMAL(9,6),
    aqi        INT,
    data_json  TEXT,
    fetched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Weather cache
CREATE TABLE IF NOT EXISTS weather_cache (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    city_name  VARCHAR(100) NOT NULL UNIQUE,
    lat        DECIMAL(9,6),
    lng        DECIMAL(9,6),
    data_json  TEXT,
    fetched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
