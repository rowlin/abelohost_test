SET NAMES utf8mb4;

DROP TABLE IF EXISTS post_views;
DROP TABLE IF EXISTS post_category;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    PRIMARY KEY (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE posts (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    content MEDIUMTEXT NOT NULL,
    image VARCHAR(255) NOT NULL,
    views INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_posts_created_at (created_at)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE post_category (
    post_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (post_id, category_id),
    KEY idx_post_category_category (category_id),
    CONSTRAINT fk_post_category_post FOREIGN KEY (post_id) REFERENCES posts (id) ON DELETE CASCADE,
    CONSTRAINT fk_post_category_category FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE post_views (
    post_id INT UNSIGNED NOT NULL,
    ip VARCHAR(45) NOT NULL,
    viewed_at DATETIME NOT NULL,
    PRIMARY KEY (post_id, ip),
    CONSTRAINT fk_post_views_post FOREIGN KEY (post_id) REFERENCES posts (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

INSERT INTO categories (id, title, description) VALUES
    (1, 'Technology', 'Articles about web development, tools and architecture.'),
    (2, 'Travel', 'Notes about trips, cities and routes.'),
    (3, 'Cooking', 'Recipes and stories about food.');

INSERT INTO posts (id, title, description, content, image, views, created_at) VALUES
    (1, 'Docker for small projects',
     'How a containerized environment saves time and removes the "works on my machine" problem.',
     'Containers make the environment reproducible: the same stack runs on any machine. For a small project a few services are enough: a web server, PHP and a database. Do not overcomplicate it: start with a simple compose file and add services as needed.',
     'https://picsum.photos/seed/abelohost-1/640/400', 184, '2026-12-08 09:30:00'),
    (2, 'Clean architecture in PHP without frameworks',
     'How to separate controllers, services and repositories so the code stays readable.',
     'The controller layer accepts a request and builds a response. The service layer holds business logic. The repository layer is responsible for data access. This separation makes testing easier and lets you swap the storage without rewriting controllers.',
     'https://picsum.photos/seed/abelohost-2/640/400', 121, '2026-12-05 14:10:00'),
    (3, 'MVC in practice: controllers, models and views',
     'What each layer is responsible for and how to keep MVC from becoming a mess.',
     'The model describes data and the rules for working with it, the view is responsible for presentation, and the controller connects them. The main rule: business logic must not leak into templates, and SQL must not leak into controllers.',
     'https://picsum.photos/seed/abelohost-3/640/400', 97, '2026-11-27 11:00:00'),
    (4, 'A week in Tbilisi: what to see',
     'A seven-day route: the old town, the fortress, the sulfur baths and the surroundings.',
     'Start with a walk through the Old Town and a climb to Narikala Fortress. The next day, visit the sulfur baths and the Abanotubani district. Mtskheta, the ancient capital of Georgia, deserves a separate day.',
     'https://picsum.photos/seed/abelohost-4/640/400', 263, '2026-12-06 18:20:00'),
    (5, 'How to plan a weekend route',
     'A simple algorithm: pick a direction, work out the logistics and leave time to rest.',
     'Do not try to fit ten locations into two days. Choose three key points, check the transport schedule and leave a buffer for unexpected events. A good route is one you want to come back to.',
     'https://picsum.photos/seed/abelohost-5/640/400', 58, '2026-11-21 08:45:00'),
    (6, 'Pasta carbonara: the basic recipe',
     'No cream: guanciale, eggs, pecorino and plenty of black pepper.',
     'Fry the guanciale until crisp and cook the spaghetti al dente. Mix the eggs with grated pecorino, combine with the pasta off the heat and add a little pasta water to make the sauce creamy.',
     'https://picsum.photos/seed/abelohost-6/640/400', 172, '2026-12-03 19:00:00'),
    (7, 'Sourdough bread at home',
     'How to grow a starter and bake your first loaf with a crusty crust.',
     'A starter takes patience: mix flour and water every 12 hours until the mixture rises consistently. For the first loaf, bake it in a cast-iron pot with a lid - this traps steam and gives a crusty crust.',
     'https://picsum.photos/seed/abelohost-7/640/400', 89, '2026-11-29 10:15:00'),
    (8, 'Smoothie bowl for breakfast',
     'A quick breakfast: frozen berries, banana and yogurt.',
     'Blend a banana, a handful of frozen berries and natural yogurt. Add a little milk to reach the desired consistency. Top with granola and fresh fruit.',
     'https://picsum.photos/seed/abelohost-8/640/400', 41, '2026-11-18 07:50:00'),
    (9, 'Five tools for the traveling developer',
     'A laptop, a router, a power bank and a couple more things that help on the road.',
     'A workspace on a trip starts with reliable internet and power. A compact router and a large power bank solve most problems. Do not forget a data backup and an offline copy of the documentation.',
     'https://picsum.photos/seed/abelohost-9/640/400', 76, '2026-12-01 12:00:00');

INSERT INTO post_category (post_id, category_id) VALUES
    (1, 1),
    (2, 1),
    (3, 1),
    (4, 2),
    (5, 2),
    (6, 3),
    (7, 3),
    (8, 3),
    (9, 1),
    (9, 2);
