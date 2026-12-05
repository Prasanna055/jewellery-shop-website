CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  phone VARCHAR(30) NOT NULL DEFAULT '',
  role ENUM('client', 'admin') NOT NULL DEFAULT 'client',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS password_reset_otps (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  email VARCHAR(160) NOT NULL,
  otp_hash VARCHAR(255) NOT NULL,
  attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  send_count SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  window_started_at INT UNSIGNED NOT NULL,
  last_sent_at INT UNSIGNED NOT NULL,
  expires_at INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_pwdreset_user (user_id),
  INDEX idx_pwdreset_email (email),
  CONSTRAINT fk_pwdreset_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  image VARCHAR(255) NOT NULL DEFAULT '',
  sort_order SMALLINT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS collections (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  collection_key VARCHAR(80) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  note VARCHAR(160) NOT NULL DEFAULT '',
  copy TEXT NOT NULL,
  image VARCHAR(255) NOT NULL DEFAULT '',
  sort_order SMALLINT NOT NULL DEFAULT 0,
  featured TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(80) NOT NULL UNIQUE,
  name VARCHAR(180) NOT NULL,
  category VARCHAR(80) NOT NULL,
  collection_name VARCHAR(100) NOT NULL DEFAULT '',
  meta VARCHAR(255) NOT NULL DEFAULT '',
  description TEXT NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  mrp DECIMAL(12,2) NOT NULL DEFAULT 0,
  rating DECIMAL(2,1) NOT NULL DEFAULT 4.7,
  reviews_count INT UNSIGNED NOT NULL DEFAULT 0,
  image VARCHAR(255) NOT NULL DEFAULT '',
  badge VARCHAR(40) NOT NULL DEFAULT '',
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  featured TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('active', 'draft') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_products_category (category),
  INDEX idx_products_collection (collection_name),
  INDEX idx_products_status_featured (status, featured)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS coupons (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(40) NOT NULL UNIQUE,
  type ENUM('percent', 'fixed') NOT NULL DEFAULT 'percent',
  value DECIMAL(10,2) NOT NULL,
  min_spend DECIMAL(12,2) NOT NULL DEFAULT 0,
  active TINYINT(1) NOT NULL DEFAULT 1,
  expires_at DATE NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS wishlists (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  product_sku VARCHAR(80) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_wishlist_user_product (user_id, product_sku),
  CONSTRAINT fk_wishlist_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_wishlist_product FOREIGN KEY (product_sku) REFERENCES products(sku) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  order_number VARCHAR(40) NOT NULL UNIQUE,
  user_id BIGINT UNSIGNED NOT NULL,
  email VARCHAR(160) NOT NULL,
  customer_name VARCHAR(100) NOT NULL DEFAULT '',
  subtotal DECIMAL(12,2) NOT NULL DEFAULT 0,
  discount DECIMAL(12,2) NOT NULL DEFAULT 0,
  coupon_code VARCHAR(40) NOT NULL DEFAULT '',
  total DECIMAL(12,2) NOT NULL DEFAULT 0,
  status ENUM('placed', 'paid', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'placed',
  payment_method VARCHAR(30) NOT NULL DEFAULT 'cod',
  payment_status VARCHAR(30) NOT NULL DEFAULT 'pending',
  ship_name VARCHAR(100) NOT NULL,
  ship_phone VARCHAR(30) NOT NULL,
  ship_line VARCHAR(255) NOT NULL,
  ship_city VARCHAR(100) NOT NULL,
  ship_pincode CHAR(6) NOT NULL,
  ship_state VARCHAR(100) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_orders_user_date (user_id, created_at),
  CONSTRAINT fk_order_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  product_sku VARCHAR(80) NOT NULL,
  product_name VARCHAR(180) NOT NULL,
  image VARCHAR(255) NOT NULL DEFAULT '',
  price DECIMAL(12,2) NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  CONSTRAINT fk_order_item_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS return_requests (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  return_number VARCHAR(40) NOT NULL UNIQUE,
  order_id BIGINT UNSIGNED NOT NULL,
  order_number VARCHAR(40) NOT NULL,
  user_id BIGINT UNSIGNED NULL,
  email VARCHAR(160) NOT NULL,
  product_sku VARCHAR(80) NOT NULL,
  product_name VARCHAR(180) NOT NULL,
  quantity INT UNSIGNED NOT NULL DEFAULT 1,
  reason VARCHAR(60) NOT NULL DEFAULT 'size',
  resolution VARCHAR(30) NOT NULL DEFAULT 'refund',
  note TEXT NULL,
  status ENUM('requested', 'approved', 'pickup', 'received', 'refunded', 'rejected') NOT NULL DEFAULT 'requested',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_returns_user (user_id, created_at),
  INDEX idx_returns_email (email),
  INDEX idx_returns_order (order_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reviews (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  product_sku VARCHAR(80) NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(80) NOT NULL,
  rating TINYINT UNSIGNED NOT NULL,
  title VARCHAR(100) NOT NULL DEFAULT '',
  body TEXT NOT NULL,
  status ENUM('pending', 'approved', 'hidden') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_review_user_product (product_sku, user_id),
  CONSTRAINT fk_review_product FOREIGN KEY (product_sku) REFERENCES products(sku) ON DELETE CASCADE,
  CONSTRAINT fk_review_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contact_messages (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(160) NOT NULL,
  phone VARCHAR(30) NOT NULL DEFAULT '',
  subject VARCHAR(180) NOT NULL DEFAULT '',
  message TEXT NOT NULL,
  kind ENUM('contact', 'appointment') NOT NULL DEFAULT 'contact',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS newsletter_subscribers (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(160) NOT NULL UNIQUE,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO categories (name, image, sort_order) VALUES
('Rings', 'categories/diamond-cat-rings.jpg', 1),
('Earrings', 'categories/diamond-cat-earrings.jpg', 2),
('Necklaces', 'categories/diamond-cat-necklaces.jpg', 3),
('Mangalsutra', 'categories/diamond-cat-mangalsutra.jpg', 4),
('Bangles', 'categories/diamond-cat-bangles.jpg', 5),
('Bracelets', 'categories/diamond-cat-bracelets.jpg', 6),
('Pendants', 'categories/diamond-cat-pendants.jpg', 7),
('Bridal', 'categories/diamond-cat-bridal.jpg', 8);

INSERT IGNORE INTO collections (collection_key, name, note, copy, image, sort_order) VALUES
('aurore', 'Aurore', 'Dawn diamonds', 'Brilliant solitaires and wedding bands drawn for the first light of a life together.', 'collections/bridal-diamond-necklace-bust.jpg', 1),
('jardin', 'Jardin', 'Diamond blooms', 'White diamonds set like a garden held still.', 'collections/bridal-pearl-diamond-jewellery-set.jpg', 2),
('nuit', 'Nuit', 'White evenings', 'Cool platinum and white diamonds for the hours after the world goes quiet.', 'collections/diamond-necklace-set-display.jpg', 3),
('vivaha', 'Vivaha', 'The bridal ledger', 'Uncut and brilliant diamonds for the seven steps.', 'collections/bridal-diamond-choker-model.jpg', 4),
('kanaka', 'Kanaka', 'Diamonds, by the stone', 'Hand-set pavé with a weight you can feel.', 'collections/diamond-bangles-retail-display.jpg', 5),
('nakshatra', 'Nakshatra', 'Everyday light', 'Small diamonds for the way you live now.', 'collections/diamond-teardrop-pendant-model.jpg', 6),
('megha', 'Megha', 'Monsoon pearls', 'Freshwater pearls and brushed gold, strung for the soft light after rain.', 'collections/joy-col-megha.jpg', 7),
('aranya', 'Aranya', 'Forest emeralds', 'Carved emeralds in yellow gold, drawn from the shade of old gardens.', 'collections/joy-col-aranya.jpg', 8),
('sandhya', 'Sandhya', 'Twilight rubies', 'Burmese rubies and warm gold for the hour when the day lets go.', 'collections/joy-col-sandhya.jpg', 9),
('tara', 'Tara', 'Star-set solitaires', 'Round solitaires set high so they catch every small movement of light.', 'collections/joy-col-tara.jpg', 10),
('kalpa', 'Kalpa', 'Heirloom gold', 'Temple-worked gold, coin by coin, in the manner of pieces kept for generations.', 'collections/joy-col-kalpa.jpg', 11),
('ira', 'Ira', 'Quiet diamonds', 'Slim diamond bangles made to be stacked, worn and never put away.', 'collections/joy-col-ira.jpg', 12),
('sona', 'Sona', 'Pure gold classics', 'Plain 22k gold bangles, polished by hand, chosen for their weight and sound.', 'collections/joy-col-sona.jpg', 13),
('mriga', 'Mriga', 'Ruby and gold', 'A single pear-cut ruby held in gold, the collection''s quiet centre.', 'collections/joy-col-mriga.jpg', 14),
('neel', 'Neel', 'Blue sapphires', 'Ceylon sapphires framed in diamonds, for evenings that ask for depth.', 'collections/joy-col-neel.jpg', 15),
('oorja', 'Oorja', 'Bold gold', 'Hammered gold cuffs with a sculptural line, made for a stronger wrist.', 'collections/joy-col-oorja.jpg', 16),
('prerna', 'Prerna', 'Modern minimal', 'Round gold hoops and clean geometry, finished with nothing extra.', 'collections/joy-col-prerna.jpg', 17),
('riya', 'Riya', 'Fine chains', 'Three weights of gold chain, layered or worn alone.', 'collections/joy-col-riya.jpg', 18),
('suhani', 'Suhani', 'Bridal polki', 'Uncut polki diamonds in gold, set for the wedding and every anniversary after.', 'collections/joy-col-suhani.jpg', 19),
('tanvi', 'Tanvi', 'Rose-gold everyday', 'Rose gold and small diamonds, sized for the hand that wears them daily.', 'collections/joy-col-tanvi.jpg', 20),
('utsav', 'Utsav', 'Festive gold', 'Ornate jhumkas with pearl drops, for the nights that deserve them.', 'collections/joy-col-utsav.jpg', 21),
('vaani', 'Vaani', 'Pearl drops', 'Long pearl drops on slim gold fittings, quiet at the ear.', 'collections/joy-col-vaani.jpg', 22),
('yatra', 'Yatra', 'Gold, carried', 'Coin motifs and fine chain, a small record of places travelled.', 'collections/joy-col-yatra.jpg', 23),
('zoya', 'Zoya', 'Contemporary diamonds', 'Architectural diamond rings in white gold, drawn with a sharp line.', 'collections/joy-col-zoya.jpg', 24),
('anaya', 'Anaya', 'Layered gold', 'A fine chain and a flat link, made to sit together.', 'collections/joy-col-anaya.jpg', 25),
('bela', 'Bela', 'Jasmine white gold', 'White-gold jasmine studs with diamond centres, light as the flower.', 'collections/joy-col-bela.jpg', 26);

INSERT IGNORE INTO products (sku, name, category, collection_name, meta, description, price, mrp, rating, reviews_count, image, badge, stock, featured) VALUES
('p-solitaire', 'Aurore Solitaire Ring', 'Rings', 'Aurore', 'Platinum · 2.4ct diamond', 'A hand-finished solitaire, numbered and hallmarked in our Bengaluru atelier.', 485000, 539000, 4.8, 214, 'catalog/aurea-ring-solitaire.jpg', 'Bestseller', 3, 1),
('p-pearl-choker', 'Lune Diamond Choker', 'Necklaces', 'Jardin', 'White gold · pavé diamonds', 'A close-set line of white diamonds in white gold, finished with a hidden clasp.', 132000, 149000, 4.7, 96, 'catalog/diamond-necklace-black-display.jpg', 'New', 5, 1),
('p-emerald', 'Éclat Cascade Earrings', 'Earrings', 'Nuit', 'Marquise diamonds · platinum', 'Cascading white diamonds set by hand in cool platinum.', 356000, 395000, 4.9, 63, 'catalog/diamond-chandelier-earrings-ivory.jpg', 'Rare', 2, 1),
('p-bangle', 'Lumière Diamond Bangle', 'Bangles', 'Nuit', 'Micro-pavé diamonds · white gold', 'A fine line of light, pavé-set into white gold.', 264000, 299000, 4.8, 142, 'catalog/diamond-bracelet-studio.jpg', 'Bestseller', 4, 1),
('p-deco', 'Déco Étoile Ring', 'Rings', 'Aurore', 'Baguette diamonds · white gold', 'A geometric heirloom inspired by the quiet glamour of the Art Deco era.', 178000, 199000, 4.6, 88, 'catalog/aurea-ring-deco.jpg', 'Heritage', 6, 1),
('p-sapphire', 'Nuit Diamond Pendant', 'Pendants', 'Nuit', 'White diamonds · platinum', 'A pear-cut white diamond held in a fine platinum setting.', 129000, 145000, 4.7, 74, 'catalog/diamond-teardrop-pendant-model.jpg', 'Rare', 5, 1),
('p-tennis', 'Éclat Tennis Bracelet', 'Bracelets', 'Nuit', '5.0ct diamonds · platinum', 'A classic line bracelet, set stone by stone in platinum.', 420000, 465000, 4.9, 51, 'catalog/aurea-bracelet-tennis.jpg', 'Icon', 3, 1),
('p-chandelier', 'Chandelier Royale Earrings', 'Earrings', 'Nuit', 'Marquise diamonds · 18k white gold', 'A pair of light-catching marquise diamond drops.', 243000, 279000, 4.8, 39, 'catalog/aurea-earrings-chandelier.jpg', 'Limited', 2, 1),
('p-pearl-drops', 'Lune Drop Earrings', 'Earrings', 'Jardin', 'Marquise diamonds · white gold', 'Articulated diamond drops suspended from polished white-gold posts.', 68000, 79000, 4.6, 182, 'catalog/diamond-hero-earrings.jpg', 'New', 8, 1),
('p-eternity', 'Éternité Band', 'Bridal', 'Aurore', 'Emerald-cut diamonds · platinum', 'An endless line of emerald-cut stones, set in platinum.', 124000, 139000, 4.7, 67, 'catalog/aurea-band-eternity.jpg', 'Bridal', 5, 1),
('p-torque', 'Sculpted Platinum Torque', 'Necklaces', 'Jardin', 'Hand-finished platinum', 'A sculptural neckpiece shaped and finished by hand in platinum.', 156000, 174000, 4.5, 44, 'catalog/diamond-collar-necklace-model.jpg', 'Atelier', 4, 0),
('p-cuff', 'Sculpted Platinum Cuff', 'Bangles', 'Nuit', 'Pavé accents · platinum', 'A substantial cuff with a fine trail of pavé diamonds.', 142000, 159000, 4.6, 58, 'catalog/diamond-bangles-retail-display.jpg', 'Signature', 6, 0),
('p-macro', 'Atelier Solitaire', 'Rings', 'Aurore', 'Brilliant diamond · platinum', 'A modern solitaire shaped around the character of its centre stone.', 248000, 285000, 4.8, 119, 'catalog/aurea-ring-emerald-cut.jpg', 'Atelier', 4, 0),
('p-suite', 'Aurore Ring Suite', 'Bridal', 'Aurore', 'Three-stone diamond suite', 'Three brilliant stones in a suite made for a new beginning.', 486000, 549000, 4.9, 31, 'catalog/aurea-ring-suite.jpg', 'Suite', 2, 0),
('p-mangalsutra', 'Savitri Diamond Mangalsutra', 'Mangalsutra', 'Nuit', 'Black beads · white gold · 0.6ct diamonds', 'A contemporary mangalsutra with black beads and a fine diamond pendant.', 54500, 64900, 4.8, 326, 'catalog/aurea-mangalsutra-savitri.jpg', 'Bestseller', 7, 0),
('p-gold-bangle', 'Kanaka Diamond Bangle', 'Bangles', 'Kanaka', 'Pavé diamonds · platinum · pair', 'A pair of hand-finished pavé bangles in platinum, hallmarked for a lifetime.', 89000, 104000, 4.7, 205, 'catalog/aurea-cat-bracelets.jpg', 'New', 9, 0),
('p-pendant', 'Nakshatra Diamond Pendant', 'Pendants', 'Nakshatra', 'White gold · 0.35ct diamonds', 'A small constellation of diamonds for every day.', 46800, 54900, 4.6, 268, 'catalog/aurea-pendant-nakshatra.jpg', 'Bestseller', 11, 0),
('p-bridal-necklace', 'Vivaha Diamond Bridal Necklace', 'Bridal', 'Vivaha', 'Platinum · brilliant white diamonds', 'A bridal necklace pairing brilliant-cut white diamonds in a closed-back platinum gallery.', 358000, 399000, 5.0, 27, 'catalog/bridal-diamond-necklace-portrait.jpg', 'Bridal', 3, 0),
('p-ear-hoops', 'Megha Pearl Hoop Earrings', 'Earrings', 'Megha', 'Freshwater pearls · 14k white gold', 'A slim pair of hoops set with freshwater pearls, made for daylight.', 86000, 98000, 4.7, 88, 'products/aurea-ear-hoops-megha.jpg', 'New', 8, 1),
('p-ear-studs', 'Ira Diamond Stud Earrings', 'Earrings', 'Ira', '1.0ct solitaires · platinum', 'One carat of brilliant diamond in each four-claw platinum stud.', 128000, 142000, 4.8, 141, 'products/aurea-ear-studs-ira.jpg', 'Icon', 6, 1),
('p-ear-jhumka', 'Suhani Diamond Jhumkas', 'Earrings', 'Suhani', 'Pavé diamonds · 18k yellow gold', 'Bell-shaped jhumkas fully set with pavé diamonds and an articulated fringe.', 194000, 218000, 4.9, 64, 'products/aurea-ear-jhumka-suhani.jpg', 'Limited', 3, 0),
('p-ear-cuff', 'Oorja Pavé Ear Cuff', 'Earrings', 'Oorja', 'Pavé diamonds · 14k white gold', 'A no-piercing cuff lined with pavé diamonds, worn high on the ear.', 74000, 83000, 4.6, 52, 'products/aurea-ear-cuff-oorja.jpg', 'New', 9, 0),
('p-ring-halo', 'Tara Halo Diamond Ring', 'Rings', 'Tara', '0.8ct centre · halo pavé · white gold', 'A brilliant centre stone ringed by pavé diamonds on slim shoulders.', 212000, 238000, 4.8, 97, 'products/aurea-ring-halo-tara.jpg', 'Signature', 4, 1),
('p-band-eternity-bela', 'Bela Eternity Band', 'Rings', 'Bela', 'Full pavé circle · platinum', 'An unbroken circle of pavé diamonds set entirely around a platinum band.', 162000, 181000, 4.7, 73, 'products/aurea-band-eternity-bela.jpg', 'Bridal', 5, 0),
('p-ring-three', 'Vaani Three-Stone Ring', 'Rings', 'Vaani', '1.2ct trilogy · tapered baguettes', 'Past, present and future: a brilliant centre with two tapered baguettes.', 345000, 386000, 4.9, 41, 'products/aurea-ring-three-vaani.jpg', 'Atelier', 2, 0),
('p-ring-signet', 'Yatra Diamond Signet', 'Rings', 'Yatra', 'Pavé signet · 18k yellow gold', 'A softened square signet face fully set with pavé diamonds.', 98000, 110000, 4.6, 66, 'products/aurea-ring-signet-yatra.jpg', 'New', 7, 0),
('p-neck-sapphire', 'Neel Sapphire Pendant', 'Necklaces', 'Neel', 'Ceylon sapphire · diamond halo', 'An oval Ceylon sapphire held in a halo of white diamonds.', 286000, 319000, 4.8, 58, 'products/aurea-pendant-neel.jpg', 'Rare', 3, 0),
('p-neck-tennis', 'Zoya Diamond Tennis Necklace', 'Necklaces', 'Zoya', '8.0ct total · white gold', 'A uniform river of brilliant diamonds, stone by stone, in white gold.', 475000, 529000, 4.9, 36, 'products/aurea-necklace-tennis-zoya.jpg', 'Icon', 2, 1),
('p-neck-layered', 'Anaya Layered Chain', 'Necklaces', 'Anaya', 'Two strands · 14k gold', 'Two fine chains — a bezel diamond and a slim gold bar — worn together.', 152000, 169000, 4.6, 84, 'products/aurea-necklace-layered-anaya.jpg', 'New', 6, 0),
('p-neck-rani', 'Riya Rani Haar', 'Necklaces', 'Riya', 'South-sea pearls · diamonds · 22k gold', 'Two graduated pearl strands meeting at a diamond and pearl pendant.', 560000, 624000, 4.9, 22, 'products/aurea-necklace-rani-riya.jpg', 'Suite', 1, 0),
('p-mg-prerna', 'Prerna Diamond Mangalsutra', 'Mangalsutra', 'Prerna', 'Black beads · 0.4ct diamonds · 18k gold', 'A contemporary mangalsutra: fine black beads carrying a line of diamonds.', 68000, 76000, 4.8, 154, 'products/aurea-mangalsutra-prerna.jpg', 'Bestseller', 9, 1),
('p-mg-tanvi', 'Tanvi Mangalsutra Pendant', 'Mangalsutra', 'Tanvi', 'Pear diamond drop · black beads', 'A single pear-shaped diamond suspended from a delicate black-bead chain.', 54000, 61000, 4.7, 118, 'products/aurea-mangalsutra-tanvi.jpg', 'New', 10, 0),
('p-mg-utsav', 'Utsav Gold Mangalsutra', 'Mangalsutra', 'Utsav', '22k gold · black glass beads', 'A traditional 22-karat mangalsutra with alternating gold and black beads.', 92000, 103000, 4.8, 201, 'products/aurea-mangalsutra-utsav.jpg', 'Classic', 5, 0),
('p-mg-kalpa', 'Kalpa Mangalsutra Bracelet', 'Mangalsutra', 'Kalpa', 'Black beads · diamond line', 'A double strand of black beads crossed by a line of small diamonds.', 47000, 53000, 4.6, 92, 'products/aurea-mangalsutra-kalpa.jpg', 'New', 11, 0),
('p-bd-aurika', 'Aurika Bridal Set', 'Bridal', 'Vivaha', 'Polki diamonds · pearls · 22k gold', 'A complete polki set: necklace, earrings and tikka with pearl drops.', 680000, 760000, 4.9, 18, 'products/aurea-bridal-set-aurika.jpg', 'Suite', 1, 0),
('p-bd-mriga', 'Mriga Pearl Bridal Choker', 'Bridal', 'Mriga', 'South-sea pearls · kundan · 22k gold', 'A pearl choker backed by kundan-set polki with matching studs.', 395000, 442000, 4.8, 27, 'products/aurea-bridal-choker-mriga.jpg', 'Bridal', 2, 0),
('p-pd-aranya', 'Aranya Emerald Pendant', 'Pendants', 'Aranya', 'Colombian emerald · diamond surround', 'A cushion-cut Colombian emerald ringed by white diamonds on a fine chain.', 224000, 249000, 4.8, 49, 'products/aurea-pendant-aranya.jpg', 'Rare', 4, 1);

INSERT IGNORE INTO coupons (code, type, value, min_spend, active) VALUES
('AUREA10', 'percent', 10, 0, 1),
('AUREA20', 'percent', 20, 0, 1);

-- Sample client notes (accounts are created through the registration form).
INSERT IGNORE INTO reviews (product_sku, user_id, name, rating, title, body, status) VALUES
('p-solitaire', 1, 'Meera R.', 5, 'Worth the wait', 'The stone was shown to me three times before setting and the finished ring sits exactly as promised.', 'approved'),
('p-pearl-choker', 1, 'Ananya K.', 5, 'Quietly beautiful', 'The diamonds have a soft, even light rather than a hard shine. It has become the piece I reach for most.', 'approved'),
('p-bangle', 1, 'Rahul S.', 4, 'Fine workmanship', 'Bought as an anniversary gift. The pavé line is delicate and the hallmark is clearly struck.', 'approved');
