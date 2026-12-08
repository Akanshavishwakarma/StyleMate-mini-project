CREATE DATABASE IF NOT EXISTS dress_suggestion
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dress_suggestion;

DROP TABLE IF EXISTS outfits;
CREATE TABLE outfits (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  gender ENUM('Women','Men') NOT NULL,
  occasion VARCHAR(40) NOT NULL,
  season VARCHAR(40) NOT NULL,
  style VARCHAR(40) NOT NULL,
  description TEXT NOT NULL,
  color VARCHAR(40) NOT NULL,
  image_url VARCHAR(500) NOT NULL
);

INSERT INTO outfits (title, gender, occasion, season, style, description, color, image_url) VALUES
('Smart College Casual', 'Women', 'College', 'Summer', 'Western', 'Pair a comfortable top with straight-fit jeans and clean sneakers for an easy everyday look.', 'Ivory', 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=900'),
('Relaxed Campus Look', 'Men', 'College', 'All Season', 'Western', 'Try a solid T-shirt, denim jeans and casual shoes for a simple campus outfit.', 'Blue', 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=900'),
('Office Classic', 'Women', 'Office', 'All Season', 'Formal', 'A tailored shirt with straight trousers and minimal accessories creates a polished look.', 'Beige', 'https://images.unsplash.com/photo-1485230895905-ec40ba36b9bc?w=900'),
('Modern Workwear', 'Men', 'Office', 'All Season', 'Formal', 'Choose a crisp shirt, formal trousers and comfortable loafers for a professional outfit.', 'Navy', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=900'),
('Party Night Glam', 'Women', 'Party', 'Winter', 'Western', 'A statement dress with boots and subtle jewellery is a confident evening option.', 'Black', 'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=900'),
('Festive Party Style', 'Women', 'Party', 'All Season', 'Indo-Western', 'Style a festive kurta set with earrings and elegant sandals for a celebration.', 'Pink', 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=900'),
('Wedding Guest Elegance', 'Women', 'Wedding', 'All Season', 'Traditional', 'A graceful saree or lehenga with coordinated accessories works beautifully for wedding celebrations.', 'Rose', 'https://images.unsplash.com/photo-1583391733956-6c78276477e3?w=900'),
('Classic Wedding Look', 'Men', 'Wedding', 'Winter', 'Traditional', 'A kurta with a Nehru jacket and formal footwear creates a refined traditional look.', 'Cream', 'https://images.unsplash.com/photo-1617137968427-85924c800a22?w=900'),
('Weekend Comfort', 'Women', 'Casual', 'Summer', 'Western', 'A breathable cotton top, relaxed trousers and sandals are ideal for a casual day out.', 'White', 'https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=900'),
('Easy Everyday Outfit', 'Men', 'Casual', 'Summer', 'Western', 'A lightweight shirt with chinos gives a comfortable and neat everyday appearance.', 'Olive', 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=900'),
('Dinner Date Look', 'Women', 'Date', 'Winter', 'Western', 'Try a fitted top, dark jeans and a light jacket for a relaxed dinner-date outfit.', 'Burgundy', 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=900'),
('Smart Date Night', 'Men', 'Date', 'All Season', 'Formal', 'A well-fitted shirt, dark trousers and clean shoes make a smart casual combination.', 'Charcoal', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=900');
