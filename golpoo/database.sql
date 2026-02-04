-- Golpoo Skincare eCommerce Database Schema
-- Database: golpoo_db

CREATE DATABASE IF NOT EXISTS golpoo_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE golpoo_db;

-- Categories Table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    name_bn VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    image VARCHAR(255),
    parent_id INT DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Brands Table
CREATE TABLE brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    logo VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products Table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    name_bn VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    description_bn TEXT,
    short_description VARCHAR(500),
    short_description_bn VARCHAR(500),
    price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2) DEFAULT NULL,
    sku VARCHAR(100),
    stock_quantity INT DEFAULT 0,
    category_id INT,
    brand_id INT,
    image VARCHAR(255),
    images TEXT,
    is_featured TINYINT(1) DEFAULT 0,
    is_bestseller TINYINT(1) DEFAULT 0,
    is_new TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Skin Concerns Table
CREATE TABLE skin_concerns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    name_bn VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    image VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Product Concerns (Many-to-Many)
CREATE TABLE product_concerns (
    product_id INT,
    concern_id INT,
    PRIMARY KEY (product_id, concern_id),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (concern_id) REFERENCES skin_concerns(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    address TEXT,
    city VARCHAR(100),
    is_admin TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Orders Table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    user_id INT,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255),
    customer_phone VARCHAR(20) NOT NULL,
    shipping_address TEXT NOT NULL,
    shipping_city VARCHAR(100),
    subtotal DECIMAL(10,2) NOT NULL,
    shipping_cost DECIMAL(10,2) DEFAULT 0,
    discount DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cod', 'bkash', 'nagad', 'rocket', 'card') DEFAULT 'cod',
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    transaction_id VARCHAR(255),
    order_status ENUM('pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Order Items Table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT,
    product_name VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Banners Table
CREATE TABLE banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    title_bn VARCHAR(255),
    subtitle VARCHAR(255),
    subtitle_bn VARCHAR(255),
    image VARCHAR(255) NOT NULL,
    link VARCHAR(255),
    position ENUM('hero', 'promo', 'sidebar') DEFAULT 'hero',
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Settings Table
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Coupons Table
CREATE TABLE coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    discount_type ENUM('percentage', 'fixed') DEFAULT 'percentage',
    discount_value DECIMAL(10,2) NOT NULL,
    min_order_amount DECIMAL(10,2) DEFAULT 0,
    max_uses INT DEFAULT NULL,
    used_count INT DEFAULT 0,
    valid_from DATE,
    valid_until DATE,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Reviews Table
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT,
    customer_name VARCHAR(255),
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    is_approved TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Wishlist Table
CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_wishlist (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Default Admin User (Password: admin123)
INSERT INTO users (name, email, phone, password, is_admin) VALUES
('Admin', 'admin@golpoo.com', '01700000000', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- Insert Default Categories
INSERT INTO categories (name, name_bn, slug, sort_order) VALUES
('Skin Care', 'স্কিন কেয়ার', 'skin-care', 1),
('Hair Care', 'হেয়ার কেয়ার', 'hair-care', 2),
('Makeup', 'মেকআপ', 'makeup', 3),
('Body Care', 'বডি কেয়ার', 'body-care', 4),
('Face Wash', 'ফেস ওয়াশ', 'face-wash', 5),
('Moisturizer', 'ময়েশ্চারাইজার', 'moisturizer', 6),
('Sunscreen', 'সানস্ক্রিন', 'sunscreen', 7),
('Serum', 'সিরাম', 'serum', 8),
('Toner', 'টোনার', 'toner', 9),
('Lip Care', 'লিপ কেয়ার', 'lip-care', 10);

-- Insert Skin Concerns
INSERT INTO skin_concerns (name, name_bn, slug) VALUES
('Acne', 'ব্রণ', 'acne'),
('Anti Aging', 'অ্যান্টি এজিং', 'anti-aging'),
('Dark Spots', 'কালো দাগ', 'dark-spots'),
('Dry Skin', 'শুষ্ক ত্বক', 'dry-skin'),
('Oily Skin', 'তৈলাক্ত ত্বক', 'oily-skin'),
('Sensitive Skin', 'সেনসিটিভ স্কিন', 'sensitive-skin'),
('Pigmentation', 'পিগমেন্টেশন', 'pigmentation'),
('Dark Circles', 'ডার্ক সার্কেল', 'dark-circles'),
('Sun Protection', 'সান প্রোটেকশন', 'sun-protection'),
('Whitening', 'হোয়াইটেনিং', 'whitening');

-- Insert Sample Brands
INSERT INTO brands (name, slug) VALUES
('Cetaphil', 'cetaphil'),
('Neutrogena', 'neutrogena'),
('The Ordinary', 'the-ordinary'),
('CeraVe', 'cerave'),
('La Roche-Posay', 'la-roche-posay'),
('Himalaya', 'himalaya'),
('Pond''s', 'ponds'),
('Nivea', 'nivea'),
('Garnier', 'garnier'),
('Lakme', 'lakme');

-- Insert Sample Products
INSERT INTO products (name, name_bn, slug, description_bn, short_description_bn, price, sale_price, category_id, brand_id, is_featured, is_bestseller, stock_quantity) VALUES
('Cetaphil Gentle Skin Cleanser', 'সেটাফিল জেন্টল স্কিন ক্লিনজার', 'cetaphil-gentle-skin-cleanser', 'সব ধরনের ত্বকের জন্য উপযুক্ত মৃদু ক্লিনজার। ত্বকের প্রাকৃতিক আর্দ্রতা বজায় রাখে এবং ত্বককে পরিষ্কার ও সতেজ করে।', 'সব ধরনের ত্বকের জন্য মৃদু ক্লিনজার', 850.00, 750.00, 5, 1, 1, 1, 50),
('Neutrogena Hydro Boost', 'নিউট্রোজেনা হাইড্রো বুস্ট', 'neutrogena-hydro-boost', 'হায়ালুরোনিক অ্যাসিড সমৃদ্ধ ময়েশ্চারাইজার যা ত্বককে ৪৮ ঘন্টা আর্দ্র রাখে।', 'হায়ালুরোনিক অ্যাসিড সমৃদ্ধ ময়েশ্চারাইজার', 1200.00, NULL, 6, 2, 1, 1, 30),
('The Ordinary Niacinamide 10%', 'দ্য অর্ডিনারি নিয়াসিনামাইড ১০%', 'the-ordinary-niacinamide', 'ব্রণ ও পোরস কমাতে সাহায্য করে। তৈলাক্ত ত্বকের জন্য আদর্শ।', 'ব্রণ ও পোরস নিয়ন্ত্রণে কার্যকর সিরাম', 950.00, 850.00, 8, 3, 1, 1, 45),
('CeraVe Moisturizing Cream', 'সেরাভি ময়েশ্চারাইজিং ক্রিম', 'cerave-moisturizing-cream', 'সেরামাইড সমৃদ্ধ ক্রিম যা ত্বকের প্রতিরক্ষা বাধা মজবুত করে।', 'সেরামাইড সমৃদ্ধ ময়েশ্চারাইজিং ক্রিম', 1500.00, 1350.00, 6, 4, 1, 0, 25),
('La Roche-Posay Anthelios SPF50+', 'লা রোশ-পোসে অ্যান্থেলিওস SPF50+', 'la-roche-posay-anthelios', 'উচ্চ সুরক্ষা সানস্ক্রিন। UVA ও UVB রশ্মি থেকে সুরক্ষা দেয়।', 'SPF50+ উচ্চ সুরক্ষা সানস্ক্রিন', 1800.00, NULL, 7, 5, 1, 1, 20),
('Himalaya Neem Face Wash', 'হিমালয়া নিম ফেস ওয়াশ', 'himalaya-neem-face-wash', 'নিম ও হলুদ সমৃদ্ধ ফেস ওয়াশ। ব্রণ প্রতিরোধে কার্যকর।', 'নিম ও হলুদ সমৃদ্ধ অ্যান্টি-ব্রণ ফেস ওয়াশ', 250.00, 220.00, 5, 6, 0, 1, 100),
('Pond''s Age Miracle Day Cream', 'পন্ডস এজ মিরাকল ডে ক্রিম', 'ponds-age-miracle-day-cream', 'রেটিনল-সি কমপ্লেক্স সমৃদ্ধ অ্যান্টি-এজিং ক্রিম।', 'অ্যান্টি-এজিং ডে ক্রিম', 650.00, NULL, 6, 7, 0, 1, 40),
('Nivea Soft Moisturizing Cream', 'নিভিয়া সফট ময়েশ্চারাইজিং ক্রিম', 'nivea-soft-cream', 'হালকা টেক্সচারের ময়েশ্চারাইজিং ক্রিম। মুখ ও শরীরে ব্যবহারযোগ্য।', 'হালকা টেক্সচারের ময়েশ্চারাইজার', 350.00, 299.00, 6, 8, 0, 1, 80),
('Garnier Vitamin C Serum', 'গার্নিয়ার ভিটামিন সি সিরাম', 'garnier-vitamin-c-serum', 'ভিটামিন সি সমৃদ্ধ ব্রাইটেনিং সিরাম। কালো দাগ কমাতে সাহায্য করে।', 'ভিটামিন সি ব্রাইটেনিং সিরাম', 550.00, 499.00, 8, 9, 1, 0, 60),
('Lakme Sun Expert SPF50', 'লাক্মে সান এক্সপার্ট SPF50', 'lakme-sun-expert-spf50', 'হালকা ও নন-গ্রিসি সানস্ক্রিন। দৈনন্দিন ব্যবহারের জন্য উপযুক্ত।', 'হালকা টেক্সচারের সানস্ক্রিন', 450.00, NULL, 7, 10, 0, 1, 55);

-- Insert Default Settings
INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'গল্পু'),
('site_name_en', 'Golpoo'),
('site_tagline', 'আপনার সৌন্দর্যের সঙ্গী'),
('site_email', 'info@golpoo.com'),
('site_phone', '+880 1700-000000'),
('site_address', 'ঢাকা, বাংলাদেশ'),
('shipping_cost_dhaka', '60'),
('shipping_cost_outside', '120'),
('free_shipping_min', '2000'),
('currency_symbol', '৳'),
('bkash_number', '01700000000'),
('nagad_number', '01800000000'),
('rocket_number', '01900000000');
