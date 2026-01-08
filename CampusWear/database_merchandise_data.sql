USE campuswear_db;

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'AFBA'), 'AFBA Classic Polo Shirt', 'Premium cotton polo shirt with AFBA logo embroidery. Perfect for business events and casual wear.', 450.00, 50, 'S, M, L, XL', 'Navy Blue, White'),
((SELECT id FROM organizations WHERE name = 'AFBA'), 'AFBA Executive Tote Bag', 'Professional tote bag with multiple compartments. Ideal for carrying documents and laptop.', 350.00, 30, 'One Size', 'Black, Brown');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'COMSOC'), 'COMSOC Tech Hoodie', 'Comfortable hoodie with COMSOC branding. Perfect for coding sessions and tech meetups.', 650.00, 40, 'S, M, L, XL, XXL', 'Black, Gray'),
((SELECT id FROM organizations WHERE name = 'COMSOC'), 'COMSOC Laptop Sticker Pack', 'Set of 10 premium vinyl stickers featuring COMSOC logo and tech designs.', 150.00, 100, 'One Size', 'Various');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'ITECH'), 'ITECH Programmer T-Shirt', '100% cotton t-shirt with witty programming quotes and ITECH logo.', 380.00, 60, 'S, M, L, XL', 'Navy, White, Gray'),
((SELECT id FROM organizations WHERE name = 'ITECH'), 'ITECH USB Flash Drive 32GB', 'High-speed USB 3.0 flash drive with ITECH branding. Perfect for storing code and projects.', 280.00, 80, 'One Size', 'Black, Blue');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'JPIIE'), 'JPIIE Educator Sweatshirt', 'Warm and cozy sweatshirt designed for future educators. Features JPIIE logo.', 550.00, 35, 'S, M, L, XL', 'Maroon, Navy'),
((SELECT id FROM organizations WHERE name = 'JPIIE'), 'JPIIE Notebook Set', 'Set of 3 premium notebooks with JPIIE cover design. Perfect for lesson planning.', 250.00, 50, 'One Size', 'Various');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'OECES'), 'OECES Engineering Cap', 'Classic baseball cap with OECES embroidery. Adjustable strap for perfect fit.', 320.00, 45, 'One Size', 'Black, Navy, Gray'),
((SELECT id FROM organizations WHERE name = 'OECES'), 'OECES Circuit Design T-Shirt', 'T-shirt featuring electronic circuit patterns and OECES branding.', 400.00, 55, 'S, M, L, XL', 'Black, White');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'PSYCHSOC'), 'PSYCHSOC Mindful Hoodie', 'Comfortable hoodie promoting mental wellness. Features PSYCHSOC logo.', 580.00, 40, 'S, M, L, XL', 'Purple, Gray'),
((SELECT id FROM organizations WHERE name = 'PSYCHSOC'), 'PSYCHSOC Psychology Journal', 'Premium journal with psychology-themed cover. Perfect for notes and reflections.', 280.00, 60, 'One Size', 'Various');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'SEES'), 'SEES Power Up T-Shirt', 'T-shirt with electrical engineering theme and SEES logo. 100% cotton.', 390.00, 50, 'S, M, L, XL', 'Blue, Black'),
((SELECT id FROM organizations WHERE name = 'SEES'), 'SEES Engineering Tool Kit', 'Compact tool kit with essential tools for electrical projects. Includes SEES branding.', 450.00, 25, 'One Size', 'Black');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'PSTO'), 'PSTO Technical Polo', 'Professional polo shirt with PSTO logo. Ideal for technical presentations.', 480.00, 45, 'S, M, L, XL', 'Navy, White'),
((SELECT id FROM organizations WHERE name = 'PSTO'), 'PSTO Tech Backpack', 'Durable backpack with laptop compartment and PSTO branding. Water-resistant material.', 750.00, 30, 'One Size', 'Black, Gray');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'YSFPA'), 'YSFPA Lab Coat', 'Professional lab coat with YSFPA embroidery. Perfect for laboratory sessions.', 650.00, 35, 'S, M, L, XL', 'White'),
((SELECT id FROM organizations WHERE name = 'YSFPA'), 'YSFPA Scientific Calculator', 'Advanced scientific calculator with YSFPA branding. Essential for science students.', 420.00, 40, 'One Size', 'Black, Blue');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'CSC'), 'CSC Cultural T-Shirt', 'Vibrant t-shirt celebrating cultural diversity. Features CSC logo and cultural patterns.', 380.00, 50, 'S, M, L, XL', 'Various Colors'),
((SELECT id FROM organizations WHERE name = 'CSC'), 'CSC Cultural Tote Bag', 'Eco-friendly tote bag with cultural designs and CSC branding.', 320.00, 40, 'One Size', 'Natural, Black');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'SDSS'), 'SDSS Leadership Polo', 'Professional polo shirt for student leaders. Features SDSS logo.', 450.00, 45, 'S, M, L, XL', 'Navy, White'),
((SELECT id FROM organizations WHERE name = 'SDSS'), 'SDSS Planner 2024', 'Comprehensive planner with SDSS branding. Perfect for organizing activities.', 280.00, 60, 'One Size', 'Various');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'Arise and Shine'), 'Arise and Shine Faith T-Shirt', 'Inspirational t-shirt with faith-based messages and organization logo.', 350.00, 55, 'S, M, L, XL', 'White, Navy, Gray'),
((SELECT id FROM organizations WHERE name = 'Arise and Shine'), 'Arise and Shine Devotional Journal', 'Beautiful journal for daily reflections and spiritual growth.', 250.00, 70, 'One Size', 'Various');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'BHB'), 'BHB Brotherhood Hoodie', 'Premium hoodie symbolizing brotherhood and unity. Features BHB logo.', 600.00, 40, 'S, M, L, XL, XXL', 'Black, Navy'),
((SELECT id FROM organizations WHERE name = 'BHB'), 'BHB Brotherhood Cap', 'Classic cap with BHB embroidery. Represents honor and brotherhood.', 300.00, 50, 'One Size', 'Black, Navy');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'Indak Batangan'), 'Indak Batangan Dance T-Shirt', 'Comfortable t-shirt perfect for dance practices. Features Indak Batangan logo.', 380.00, 50, 'S, M, L, XL', 'Black, White, Red'),
((SELECT id FROM organizations WHERE name = 'Indak Batangan'), 'Indak Batangan Dance Bag', 'Spacious bag for dance gear and costumes. Water-resistant material.', 450.00, 35, 'One Size', 'Black, Red');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'DAS'), 'DAS Drama T-Shirt', 'T-shirt celebrating drama and arts. Features theatrical designs and DAS logo.', 380.00, 45, 'S, M, L, XL', 'Black, White, Purple'),
((SELECT id FROM organizations WHERE name = 'DAS'), 'DAS Script Notebook', 'Special notebook for scripts and creative writing. Perfect for drama students.', 280.00, 60, 'One Size', 'Various');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'Kataga'), 'Kataga Literary T-Shirt', 'T-shirt for book lovers and writers. Features literary quotes and Kataga logo.', 380.00, 50, 'S, M, L, XL', 'Navy, Gray, White'),
((SELECT id FROM organizations WHERE name = 'Kataga'), 'Kataga Writing Set', 'Premium pen and notebook set with Kataga branding. Perfect for writers.', 350.00, 40, 'One Size', 'Various');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'Mozart\'s Guild'), 'Mozart\'s Guild Music T-Shirt', 'T-shirt celebrating music and harmony. Features musical notes and organization logo.', 400.00, 45, 'S, M, L, XL', 'Black, White, Gold'),
((SELECT id FROM organizations WHERE name = 'Mozart\'s Guild'), 'Mozart\'s Guild Music Note Cap', 'Stylish cap with music note designs and Mozart\'s Guild branding.', 320.00, 50, 'One Size', 'Black, White');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'Teatro Batangan'), 'Teatro Batangan Theater T-Shirt', 'T-shirt for theater enthusiasts. Features dramatic designs and Teatro Batangan logo.', 380.00, 40, 'S, M, L, XL', 'Black, Red, White'),
((SELECT id FROM organizations WHERE name = 'Teatro Batangan'), 'Teatro Batangan Theatrical Mask', 'Decorative theatrical mask with Teatro Batangan branding. Perfect for collectors.', 450.00, 30, 'One Size', 'Various');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'The Searcher'), 'The Searcher Media T-Shirt', 'T-shirt for media and journalism enthusiasts. Features The Searcher logo.', 380.00, 50, 'S, M, L, XL', 'Navy, White, Gray'),
((SELECT id FROM organizations WHERE name = 'The Searcher'), 'The Searcher Reporter Notebook', 'Professional notebook for journalists and writers. Features The Searcher branding.', 280.00, 60, 'One Size', 'Various');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'YSLM'), 'YSLM Leadership Polo', 'Professional polo shirt for young servant leaders. Features YSLM logo.', 450.00, 45, 'S, M, L, XL', 'Navy, White'),
((SELECT id FROM organizations WHERE name = 'YSLM'), 'YSLM Service Badge Set', 'Set of service badges and pins with YSLM branding. Perfect for recognition.', 200.00, 80, 'One Size', 'Various');

INSERT INTO merchandise (org_id, name, description, price, stock, size, color) VALUES
((SELECT id FROM organizations WHERE name = 'ISC'), 'ISC Official Polo Shirt', 'Premium polo shirt representing the Inter-School Council. Official design with ISC logo.', 550.00, 60, 'S, M, L, XL, XXL', 'Navy, White, Maroon'),
((SELECT id FROM organizations WHERE name = 'ISC'), 'ISC Leadership Hoodie', 'Comfortable hoodie for ISC members and leaders. Features ISC branding.', 680.00, 50, 'S, M, L, XL, XXL', 'Black, Navy, Gray'),
((SELECT id FROM organizations WHERE name = 'ISC'), 'ISC Official Cap', 'Classic cap with ISC embroidery. Represents unity across all organizations.', 350.00, 70, 'One Size', 'Black, Navy, White'),
((SELECT id FROM organizations WHERE name = 'ISC'), 'ISC Executive Backpack', 'Professional backpack with ISC logo. Multiple compartments for organization materials.', 850.00, 40, 'One Size', 'Black, Navy'),
((SELECT id FROM organizations WHERE name = 'ISC'), 'ISC Leadership Pin Set', 'Exclusive pin set for ISC officers and members. Premium quality with ISC branding.', 300.00, 100, 'One Size', 'Gold, Silver');