-- Sample Data for Testing
-- Run this after creating the schema to populate the database with test books

USE online_book_store;

-- Insert sample books
INSERT INTO books (title, author, price, description, created_at) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', 12.99, 'A classic American novel set in the Jazz Age, exploring themes of wealth, love, and the American Dream. The story follows Jay Gatsby and his pursuit of the elusive Daisy Buchanan.', NOW()),

('To Kill a Mockingbird', 'Harper Lee', 14.99, 'A gripping tale of racial injustice and childhood innocence in the American South during the 1930s. Through the eyes of Scout Finch, we witness her father Atticus defend a black man falsely accused of a crime.', NOW()),

('1984', 'George Orwell', 13.99, 'A dystopian social science fiction novel and cautionary tale about totalitarianism. Set in Airstrip One (formerly Great Britain), it follows Winston Smith as he rebels against the oppressive Party led by Big Brother.', NOW()),

('Pride and Prejudice', 'Jane Austen', 11.99, 'A romantic novel of manners that critiques the British landed gentry at the end of the 18th century. The story follows Elizabeth Bennet as she deals with issues of manners, upbringing, morality, and marriage.', NOW()),

('The Catcher in the Rye', 'J.D. Salinger', 10.99, 'A story about teenage rebellion and alienation narrated by Holden Caulfield, a teenager from New York City who is expelled from his prep school and spends a few days alone in the city.', NOW()),

('Harry Potter and the Sorcerer''s Stone', 'J.K. Rowling', 15.99, 'The first novel in the Harry Potter series, following a young wizard''s journey as he discovers his magical heritage on his eleventh birthday and attends Hogwarts School of Witchcraft and Wizardry.', NOW()),

('The Hobbit', 'J.R.R. Tolkien', 14.99, 'A fantasy novel about the quest of home-loving Bilbo Baggins, the hobbit, to win a share of the treasure guarded by Smaug the dragon. The story is a prequel to The Lord of the Rings.', NOW()),

('Fahrenheit 451', 'Ray Bradbury', 12.99, 'A dystopian novel about a future American society where books are outlawed and "firemen" burn any that are found. The story follows Guy Montag, a fireman who begins to question his role in society.', NOW()),

('The Lord of the Rings', 'J.R.R. Tolkien', 24.99, 'An epic high-fantasy novel following the quest to destroy the One Ring. Frodo Baggins and the Fellowship embark on a perilous journey to Mount Doom to prevent the Dark Lord Sauron from conquering Middle-earth.', NOW()),

('Animal Farm', 'George Orwell', 9.99, 'A satirical allegorical novella reflecting events leading up to the Russian Revolution and the Stalinist era. The story follows a group of farm animals who rebel against their human farmer.', NOW()),

('Brave New World', 'Aldous Huxley', 13.99, 'A dystopian novel set in a futuristic World State where citizens are environmentally engineered into an intelligence-based social hierarchy. The story explores themes of technology, control, and freedom.', NOW()),

('The Chronicles of Narnia', 'C.S. Lewis', 19.99, 'A series of seven fantasy novels following the adventures of children who play central roles in the unfolding history of the Narnian world. Features talking animals, mythical creatures, and epic battles.', NOW());

-- Note: Images are not included in this sample data
-- You can add images manually through the admin panel after importing this data
-- Or reference existing images in the public/images/ folder

SELECT 'Sample data imported successfully!' AS message;
SELECT COUNT(*) AS total_books FROM books;
