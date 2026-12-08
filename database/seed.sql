-- PS2 Gaming Portal Seed Data

INSERT INTO categories (name, slug, description) VALUES
('Action', 'action', 'Action-packed games and adventures'),
('Adventure', 'adventure', 'Explore immersive open worlds and stories'),
('Survival Horror', 'survival-horror', 'Terrifying atmospheric horror titles'),
('Racing', 'racing', 'High-speed racing and circuit simulations'),
('RPG', 'rpg', 'Epic role-playing games with rich character growth'),
('Fighting', 'fighting', 'Arcade fighting and martial arts tournaments');

INSERT INTO games (title, slug, description, category_id, release_year, developer, publisher, status, is_featured, play_count) VALUES
('Grand Theft Auto: San Andreas', 'grand-theft-auto-san-andreas', 'Five years ago, Carl Johnson escaped the pressures of Los Santos, San Andreas...', 1, 2004, 'Rockstar Games', 'Rockstar Games', 'published', 1, 142500),
('God of War II', 'god-of-war-ii', 'Kratos, the ruthless Spartan warrior, sits upon his throne as the new God of War...', 1, 2007, 'SCE Santa Monica', 'Sony Computer Entertainment', 'published', 1, 98200),
('Shadow of the Colossus', 'shadow-of-the-colossus', 'A breathtaking journey through ancient lands to defeat 16 majestic giant beasts.', 2, 2005, 'Japan Studio', 'Sony Computer Entertainment', 'published', 1, 87100),
('Silent Hill 2', 'silent-hill-2', 'After receiving a letter from his deceased wife, James heads to Silent Hill.', 3, 2001, 'Konami', 'Konami', 'published', 1, 76400),
('Final Fantasy X', 'final-fantasy-x', 'An epic tale of Tidus and summoner Yuna embarking on a pilgrimage to defeat Sin.', 5, 2001, 'Square Enix', 'Square Enix', 'published', 1, 110300),
('Gran Turismo 4', 'gran-turismo-4', 'The ultimate driving simulator featuring over 700 cars and legendary circuits.', 4, 2004, 'Polyphony Digital', 'Sony Computer Entertainment', 'published', 0, 95800);
