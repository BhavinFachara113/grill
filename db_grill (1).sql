-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 14, 2024 at 03:52 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_grill`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin_login`
--

CREATE TABLE `tbl_admin_login` (
  `login_name` varchar(80) NOT NULL,
  `login_password` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin_login`
--

INSERT INTO `tbl_admin_login` (`login_name`, `login_password`) VALUES
('prem@gmail.com', 123);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact`
--

CREATE TABLE `tbl_contact` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `gender` varchar(80) NOT NULL,
  `email` varchar(80) NOT NULL,
  `phone` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_contact`
--

INSERT INTO `tbl_contact` (`id`, `name`, `gender`, `email`, `phone`) VALUES
(1, 'prems patel', 'male', 'prem@gmail.com', 123412345);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_food`
--

CREATE TABLE `tbl_food` (
  `id` int(11) NOT NULL,
  `food` varchar(80) NOT NULL,
  `img` varchar(80) NOT NULL,
  `price` int(11) NOT NULL,
  `desci` varchar(10000) NOT NULL,
  `status` int(1) NOT NULL,
  `dis` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_food`
--

INSERT INTO `tbl_food` (`id`, `food`, `img`, `price`, `desci`, `status`, `dis`) VALUES
(13, 'Polenta', 'img/food/img1.jpg', 800, 'As far as rice-based dishes go, risotto is certainly a popular option with endless variations, including risotto alla Milanese, so named for its city of origin, Milan. The north of the country has excellent growing conditions for rice, making it the perfect ingredient for local dishes. What sets risotto alla Milanese apart from the rest is its bright yellow color, courtesy of a few strands of saffron that infuse the dish with heady aromas.  Read More: https://www.tastingtable.com/752834/20-italian-dishes-you-need-to-try-at-least-once/', 1, 2),
(14, 'Ribollita', 'img/food/img2.jpg', 680, 'Praised for its tall cypress trees and endless rolling hills, Tuscany is also the source of many hearty dishes, one of which is ribollita, a filling soup that will become your new favorite comfort meal. The name means to reboil in Italian, which is exactly what used to be done to it day after day in an effort to stretch it into one more meal. Traditionally, the dish was prepared by peasants who collected scraps of bread soaked with meat juices from luxurious feasts. The bread was then added into a seasoned broth with black cabbage and cannellini beans, topped with daily leftovers to serve it as long as possible. Unlike most bread, Tuscan bread is unsalted and is meant to be eaten with salty food, which makes it a subtle accompaniment to the central flavors of a dish.  Read More: https://www.tastingtable.com/752834/20-italian-dishes-you-need-to-try-at-least-once/', 1, 2),
(15, 'Cotoletta alla Milanese', 'img/food/img3.jpg', 640, 'This is one of those dishes that make a regular appearance on our table at home. It’s simple, it’s crunchy, it’s meaty and always satisfying. But while simple, there is somewhat of an art to getting this golden, breaded veal chop perfectly crisp outside and moist inside. All the credit to cooking and testing countless recipes, I have to say, goes to my husband Marco, who is obsessed with getting the most incredibly crisp breadcrumb coating possible. I first shared this recipe with his tried and true method for the perfect, traditional cotoletta alla milanese on my Regional Italian Food column that I write weekly for Food52. But it is too good not to share here too.', 1, 2),
(16, 'Osso Buco alla Milanese', 'img/food/img4.jpg', 500, '\"This is a dish that you have to give to the Milanese, being a specialty of Lombard cuisine. So I intend to describe it without any pretense, for fear of being mocked\". This is how Pellegrino Artusi introduces the recipe of the Milanese-style ossobuco in the first recipe book in the history of Italian cuisine: a representative dish that seems to date back as far as the Middle Ages, characterized by a particular cut of meat made extremely tender by the long cooking time and the presence of the marrow, which dissolves and makes the preparation even more succulent. Another distinctive feature of ossobuco a la Milanese is the added gremolata, chopped parsley and garlic scented with lemon peel that completes and enhances the flavor of the veal. Usually proposed as a single dish together with the inevitable risotto with saffron, ossobuco alla Milanese can also be served as a tasty second course, perhaps in the version with peas or accompanied by a nice portion of polenta. We too, like Artusi, choose to present our version of the Milanese-style ossobuco in a simple and unpretentious way... we let the taste speak for itself and take you on a journey through the traditional flavors of this territory.', 1, 2),
(17, 'Vitello Tonnato', 'img/food/img5.jpg', 580, 'When it comes to iconic dishes from the north of Italy, vitello tonnato from Piedmont is certainly a must-try. The combination of ingredients might sound peculiar, but trust us, the flavor pairings somehow work. Thin slices of veal are marinated in white wine and boiled. Nothing out of the ordinary here, but the meat is then covered in a creamy tuna, anchovy, and caper sauce and usually served cold. There are variations to the preparation of this Italian tuna sauce, and in some circumstances, homemade mayonnaise can also be incorporated into the sauce.  Read More: https://www.tastingtable.com/752834/20-italian-dishes-you-need-to-try-at-least-once/', 1, 2),
(18, 'Arancini', 'img/food/img6.jpg', 540, 'The snack dates back to when the Kalbid dynasty ruled Sicily in the 10th century. The Arabs brought rice to the island and typically flavored it with saffron, which was also introduced under their rule. While this origin story sounds plausible, the first official recipes for arancini date to the 19th century. The fried snack is often sold curbside, thanks to the convenient format of the round or cone-shaped rice balls. There are plenty of creative variations on arancini recipes as far as the fillings go, and sweet arancini made with sugar and cocoa are a popular treat. While you can enjoy the snack year-round, the fried balls are especially popular during the Santa Lucia festivities in Sicily on December 13.  Read More: https://www.tastingtable.com/752834/20-italian-dishes-you-need-to-try-at-least-once/', 1, 2),
(19, 'Spaghetti alle Vongole', 'img/food/img7.jpg', 570, 'Linguine alle Vongole, or Linguine with Clams as it’s called in the US, is spicy, briny, and glistening with an irresistibly aromatic sauce. This authentic Italian recipe will make you feel like you’re at a fancy ristorante. In reality, it’s one of the easiest Italian dishes–certainly quick and simple enough for a weeknight dinner.', 1, 2),
(21, 'Lasagna', 'img/food/img9.jpg', 550, 'There is a fresh version of lasagna that requires pre-boiling the pasta before filling it or adding sauce and then baking. There are also commercial versions, however, that allow for spreading the pasta in a baking pan and filling it or adding more liquid sauces so that the pasta softens during cooking. The sauces may be based on tomatoes and meat, cheese, pesto or even vegetables and béchamel. On top of it all, there is a layer of Parmigiano Reggiano cheese, and it is baked for a length of time that depends on the type of lasagna noodles used.  ', 1, 2),
(22, 'Cold Dishes', 'img/food/img8.jpg', 450, 'Cold dishes are the first course in traditional Chinese banquet. Salt, sugar, chili powder, light soy sauce, vinegar and sesame oil are often used to make cold dishes. Cold dishes attach great importance to the designing of the dish, which is the “shape” of the dish. Normally, cold dish can provoke people’s appetite.', 1, 3),
(23, 'Hot Dishes', 'img/food/img10.jpg', 460, 'Hot dish is a concept comparing with cold dish. Normally, main course is also called hot dish. Hot dishes are normally cooked using techniques like stir-frying, deep-frying, Liu, quick-frying, Hui, etc.', 1, 3),
(24, 'Soups and Congees', 'img/food/img11.jpg', 420, 'Instead of adding milk or cream into the soup, Chinese soups are adding refined starches from corn to thickening the soups. There are also light soups which don’t use starches. Normal ingredients for soups are vegetables and meat, like pork and chicken. Soups are served following the hot dishes. Chinese people believe that soups are good for health.', 1, 3),
(25, 'Dim Sum', 'img/food/img12.jpg', 410, 'Dim sum (点心 diǎnxin) is one of the most popular Cantonese cuisine dishes. It contains a large range of small dishes, including dumplings, rolls, cakes, and meat, seafood, dessert, and vegetable preparations. There are more than one thousand dim sum dishes in existence today.  Dim sum originated in Guangzhou city. People of Guangdong are fond of drinking tea in the morning or lunch. So, they often eat dim sum during their tea parties for breakfast and lunch. It is a popular way to get together with friends and relatives or have social gatherings. Read more about Dim sum.', 1, 3),
(26, 'Sweet and Sour Pork', 'img/food/img14.jpg', 480, 'Sweet and sour pork (糖醋里脊 tángcù lǐjǐ) has a bright orange-red color, and a delicious sweet and sour taste. At the very beginning there was only sweet and sour pork, but to meet demands, there have been some developments on this dish. Now, the pork can be substituted with other ingredients like chicken, beef, or pork ribs.', 1, 3),
(27, 'Paella', 'img/food/img15.jpg', 320, 'One of the most common and traditional Spanish dishes, paella is a saffron rice dish with beans and meat.  There are quite a lot of variations, and it can be topped with meat, fish, shrimp, or veggies. The most traditional dishes use rabbit, chicken, duck or even snails as the main protein, although seafood paella is very common.  No matter where you find it, the ingredient that doesn’t change is the saffron rice. It’s most often eaten for lunch and originates from the beautiful city of Valencia.', 1, 4),
(28, 'Pollo al Ajillo', 'img/food/img16.jpg', 390, 'Here’s a classic Spanish comfort food. Pollo al ajillo is a garlic chicken dish that’s cooked with rosemary, thyme, and a splash of white wine or sherry to give it a rich, comforting flavour.', 1, 4),
(29, 'Tortilla Española', 'img/food/img17.jpg', 380, 'Possibly the most popular and oft-eaten food in Spain, this potato omelette can be found anywhere and everyone knows how to make it.  Although it sometimes has other ingredients, the traditional version is the potato-and-egg-only omelette.', 1, 4),
(30, 'Jamón Ibérico', 'img/food/img18.jpg', 540, 'Everywhere you go, you’ll find these ham legs on display. There are two kinds, from white pigs (jamón serrano) and black pigs (jamón ibérico), but the latter is more expensive. The meat is thinly sliced off the leg and eaten with bread, as a tapas dish.', 1, 4),
(31, 'Albondigas', 'img/food/img19.jpg', 540, 'Another staple on every tapas menu, these Spanish meatballs are served in a rich tomato sauce. There are some variations, though. In some regions, the meatballs might even be made out of squid!', 1, 4),
(32, 'Chorizo', 'img/food/img20.jpg', 450, 'You may have tried this before since it’s become popular around the world, but ask any Spaniard and they’ll tell you that the best chorizo is found in Spain. This is a spicy and sweet sausage, and usually quite garlicky. You’ll find it in many other recipes to add a depth and richness in flavour. Make sure to bring a breath mint!', 1, 4),
(33, 'Tater tots', 'img/food/img21.jpg', 220, 'We love French fries, but for an American food variation on the potato theme, one beloved at Sonic drive-ins and school cafeterias everywhere, consider the Tater Tot.  Notice it often has the registered trademark – these commercial hash brown cylinders are indeed proprietary to the Ore-Ida company. If you’d been one of the Grigg brothers who founded Ore-Ida, you’d have wanted to come up with something to do with leftover slivers of cut-up potatoes, too. They added some flour and seasoning and shaped the mash into tiny tots and put them on the market in 1956. A little more than 50 years later, America is eating about 32 million kilos of these taters annually.', 1, 5),
(34, 'Cobb salad', 'img/food/img22.jpg', 290, 'The chef’s salad originated back East, but American food innovators working with lettuce out West weren’t going to be outdone.  In 1937, Bob Cobb, the owner of The Brown Derby, was scrounging around at the restaurant’s North Vine location for a meal for Sid Grauman of Grauman’s Theater when he put together a salad with what he found in the fridge: a head of lettuce, an avocado, some romaine, watercress, tomatoes, some cold chicken breast, a hard-boiled egg, chives, cheese, and some old-fashioned French dressing.  Brown Derby lore says, “He started chopping. Added some crisp bacon, swiped from a busy chef.” The salad went onto the menu and straight into the heart of Hollywood.', 1, 5),
(35, ' California roll', 'img/food/img23.jpg', 460, 'So much more than the gateway sushi, the California roll isn’t just for wimps who can’t go it raw – although that’s essentially the way it got its start in Los Angeles, where sushi chefs from Japan were trying to gain a beachhead in the late 1960s/early 1970s.  Most credit chef Manashita Ichiro and his assistant Mashita Ichiro, at L.A.’s Tokyo Kaikan restaurant, which had one of the country’s first sushi bars, with creating the “inside out” roll that preempted Americans’ aversions by putting the nori (seaweed) on the inside of the rice and substituting avocado for toro (raw fatty tuna).  The avocado-crab-cucumber roll became a hit, and from that SoCal beachhead, sushi conquered the country. After leading the charge for the sushi invasion of the 1980s, the California roll now occupies grocery stores everywhere. Wasabi anyone?', 1, 5),
(36, 'Green chile stew', 'img/food/img24.jpg', 369, 'Have pork and green chiles ever spent such delicious time together? Green chile stew has been called the queen of the New Mexican winter table, but we don’t need a cold winter day to eat this fragrant favorite.  We like it anytime – so long as the Hatch chiles are roasted fresh. Order them from Hatch Chile Express in Hatch, New Mexico, the Chile Capital of the World; they come already roasted, peeled, deseeded, chopped, and frozen.  Better yet, make the trip to green chile stew country and order up a bowl. Whether you eat it in New Mexico at a table near a kiva fireplace or at your own kitchen table, the aroma and taste are to die for, and the comfort level remarkable on the resurrection scale.', 1, 5),
(37, 'Chicago-style pizza', 'img/food/img25.jpg', 380, 'Naples gave us the first pizza, but the City of Big Shoulders (and even bigger pizzas) gave us the deep dish. The legend goes that in 1943, a visionary named Ike Sewell opened Uno’s Pizzeria in Chicago with the idea that if you made it hearty enough, pizza, which up till then had been considered a snack, could be eaten as a meal.  Whether he or his original chef Rudy Malnati originated it, one of those patron saints of pizza made it deep and piled it high, filling a tall buttery crust with lots of meat, cheese, tomato chunks, and authentic Italian spices.  Thin-crust pizza made in a brick oven has its place, but if you lust for crust, nothing satisfies quite like Chicago-style.', 1, 5),
(38, ' Reuben sandwich', 'img/food/img26.jpg', 360, 'Who knew sauerkraut could be so sexy? Was it the late-night inspiration of grocer Reuben Kulakofsky, who improvised the eponymous sandwich in 1925 to feed poker players at Omaha’s Blackstone Hotel? Or perhaps the brainchild of Arnold Rueben, the German owner of New York’s now-defunct Reuben’s Delicatessen, who came up with it in 1914?  The answer might be important for dictionary etymologies, but the better part of the secret to the Reuben is not who it’s named after but what it’s dressed with. Aficionados agree: no store-bought Russian or Thousand Island – the sauce needs to be homemade.  And you’ll want thick hand-sliced rye or pumpernickel, and good pastrami or corned beef.', 1, 5),
(39, 'Po’ boy', 'img/food/img27.jpg', 240, 'The muffaletta might be the signature sandwich of Crescent City, but the po’ boy is the “shotgun house of New Orleans cuisine.”  The traditional Louisiana sub is said to have originated in 1929, when Bennie and Clovis Martin – both of whom had been streetcar conductors and union members before opening the coffee shop that legend says became the birthplace of the po’ boy – supported striking streetcar motormen and conductors with food.  “We fed those men free of charge until the strike ended,” Bennie was quoted. “Whenever we saw one of the striking men coming, one of us would say, ‘Here comes another poor boy.’”', 1, 5),
(41, 'Grilled Chicken Street Tacos', 'img/food/img28.jpg', 540, 'Most street vendors serve tacos like these with a mixture of chopped onion and cilantro on top and an array of salsa for patrons to choose from. Our version has a lime crema sauce, but any of your favorite salsas would also be a great match for these tacos. You should be able to find street-size taco shells alongside the other tortilla offerings in your average grocery store—major brands make them now. If you can’t find the smaller ones, then just use regular-sized shells and opt for about 8 large rather than 15 street-sized tacos.', 1, 6),
(43, 'Green Chile Chicken Skillet Enchiladas', 'img/food/img30.jpg', 545, 'One of my favorite smells is arriving at the farmers’ market when they’re roasting the green chiles. If you’ve never seen or smelled them, it’s not to be missed! Using fresh roasted green chiles versus canned green chiles provides you with so much more flavor. Of course this can be said for almost anything fresh versus canned.  Of course I realize that not everyone has access to fresh roasted green chiles, so feel free to use canned green chiles for the green chile chicken enchilada skillet recipe that I’m sharing today. You can also roast green chiles at home which I’ll explain how to do below.', 1, 6),
(44, 'Chicken Enchiladas', 'img/food/img31.jpg', 589, 'When the craving for satisfying comfort food meets the need for a straightforward weeknight dinner, chicken enchiladas are a guaranteed winner. They’re easy, filling, and take less than an hour to prepare from start to finish.', 1, 6),
(45, 'Chalupas', 'img/food/img32.jpg', 630, 'Chalupas are a classic Mexican street food snack that are crispy, savory, and fun to eat. Usually chalupas are served like a tostada, but because we know you might be looking for the fluffy fry bread-like taco shell, we decided to create a version that was the best of both worlds.', 1, 6),
(46, 'Carne Asada Tacos', 'img/food/img33.jpg', 595, 'This flavorful handheld food has it all—tender marinated carne asada, an aromatic corn tortilla, and all of the classic street taco toppings. Served for lunch or dinner, these are delicious with a hearty side of refried beans and rice, or you can keep it light with corn salad.', 1, 6),
(47, 'Birria Quesatacos', 'img/food/img34.jpg', 590, 'Although birria can be served in countless ways, we love making these tacos that are stained red with the fat of the birria and seared until almost crispy. This helps melt the queso oaxaca and create what is essentially a mini quesadilla.', 1, 6),
(48, 'Nachos Supreme', 'img/food/img35.jpg', 580, 'When a plate of nachos with all the tempting toppings comes out from the kitchen, everyone is instantly excited. My nachos supreme takes nachos to another level, piled high with all the good stuff that makes nachos so irresistible.', 1, 6),
(49, 'Beef Enchiladas', 'img/food/img36.jpg', 541, 'email print These easy enchiladas are the perfect hearty meal. They are packed with ground beef, black beans made really cheesy and delicious with a sprinkling of Monterey Jack and cheddar cheese. Treat yourself to a couple of these guys with a side of Jarritos Margaritas.', 1, 6),
(51, 'Instant Pot Street Corn Queso', 'img/food/img37.jpg', 547, 'So, we’ve been eager to test & develop more yummy Instant Pot Mexican Recipes to share with you!  What are your favorite Mexican dishes? Which recipes would you like us to test in our Instant Pot Pressure Cooker? Share with us in the comments!  As summer is just around the corner, it’s fresh corn on the cobs time!! So let’s have a taste of the streets of Mexico with this creamy juicy Mexican Corn!', 1, 6);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_regestration`
--

CREATE TABLE `tbl_regestration` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(500) NOT NULL,
  `password` int(10) NOT NULL,
  `phone` double NOT NULL,
  `status` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_regestration`
--

INSERT INTO `tbl_regestration` (`id`, `name`, `email`, `password`, `phone`, `status`) VALUES
(2, 'prem', 'prem603@gmail.com', 12345, 1234543256, 1),
(6, 'prems patel', 'prem6060@gmail.com', 123, 2147483647, 1),
(10, 'shiyam', 'shiyam878@gmail.com', 123, 8759642951, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_staff`
--

CREATE TABLE `tbl_staff` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `experience` varchar(80) NOT NULL,
  `desg` varchar(80) NOT NULL,
  `status` int(1) NOT NULL,
  `img` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_staff`
--

INSERT INTO `tbl_staff` (`id`, `name`, `experience`, `desg`, `status`, `img`) VALUES
(1, 'Gordon Ramsay', '4', 'italian chef', 1, 'img/chef1.jpg'),
(2, 'Guy Fieri', '3', 'maxican chef', 1, 'img/chef2.jpg'),
(3, 'Jamie Oliver', '5', 'maxican chef', 1, 'img/chef4.jpg'),
(4, ' Rachael Ray ', '6', 'italian chef', 1, 'img/chef5.jpg'),
(5, 'Art Smith', '3', 'maxican chef', 1, 'img/chef6.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_contact`
--
ALTER TABLE `tbl_contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_food`
--
ALTER TABLE `tbl_food`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_regestration`
--
ALTER TABLE `tbl_regestration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_staff`
--
ALTER TABLE `tbl_staff`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_contact`
--
ALTER TABLE `tbl_contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_food`
--
ALTER TABLE `tbl_food`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `tbl_regestration`
--
ALTER TABLE `tbl_regestration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_staff`
--
ALTER TABLE `tbl_staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
