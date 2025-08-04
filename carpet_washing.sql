-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 15, 2025 at 03:49 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `carpet_washing`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@admin.com', '$2y$10$EFN18InMbkUaNPZjQ0Hpce7Xrf2HxpOxweSsJcgUGPbYOrFqH6wP.', NULL, '2025-03-05 03:43:07', '2025-03-05 03:43:07');

-- --------------------------------------------------------

--
-- Table structure for table `admin_password_resets`
--

CREATE TABLE `admin_password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_profiles`
--

CREATE TABLE `admin_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `image`, `description`, `created_at`, `updated_at`) VALUES
(3, 'Professional Carpet Cleaning vs. DIY:', 'professional-carpet-cleaning-vs-diy', '1747129268_steptodown.com629561 (1).jpg', '<h2>Which One is Better?</h2>\r\n\r\n<p>We know that keeping your carpets fresh and clean is essential. You can maintain a<br />\r\ncomfortable and healthy home with carpet cleaning. Because Carpets bring comfort and<br />\r\nbeauty into our homes. But also, they can gather dust, filth, and stains over time.<br />\r\nMaintaining a clean and healthy living environment requires routine cleaning. You have<br />\r\ntwo options for carpet cleaning: DIY carpet cleaning and professional carpet<br />\r\ncleaning. But which is more effective? To make it easier for you in making a decision,<br />\r\nlet&#39;s compare the two choices.</p>\r\n\r\n<h2>Why Carpet Cleaning is Important?</h2>\r\n\r\n<p>Dirty carpets can cause allergies, bad smells, and bacteria growth. Regular vacuuming<br />\r\nis too little because particles and dust insert themselves deeply in the fibers. Stains get<br />\r\nmore difficult to get rid of over time, and the carpet starts to seem lifeless. Your home<br />\r\nstays hygienic and fresh with proper cleaning.</p>\r\n\r\n<h2>Comparison Between Professional Carpet Cleaning &amp; DIY Carpet<br />\r\nCleaning</h2>\r\n\r\n<table border=\"1\" cellpadding=\"1\" cellspacing=\"1\" style=\"width:500px\">\r\n	<tbody>\r\n		<tr>\r\n			<td><strong>Factor</strong></td>\r\n			<td>Professional Carpet<br />\r\n			Cleaning</td>\r\n			<td>DIY Carpet Cleaning</td>\r\n		</tr>\r\n		<tr>\r\n			<td><strong>Deep Cleaning &amp;<br />\r\n			Effectiveness</strong></td>\r\n			<td>Uses steam and deep carpet cleaning techniques for thorough dirt and bacteria removal.</td>\r\n			<td>Limited to home machines and shampoos, may not remove deep stains effectively.</td>\r\n		</tr>\r\n		<tr>\r\n			<td><strong>Time &amp; Effort</strong></td>\r\n			<td>Saves time and effort as<br />\r\n			professionals handle everything.</td>\r\n			<td>Requires effort to rent<br />\r\n			machines, move furniture, and<br />\r\n			dry carpets.</td>\r\n		</tr>\r\n		<tr>\r\n			<td><strong>Cost</strong></td>\r\n			<td>AED 100&ndash;300 per room, varies<br />\r\n			by method and service.</td>\r\n			<td>AED 50&ndash;100 per day for<br />\r\n			rental, additional costs for<br />\r\n			cleaning solutions.</td>\r\n		</tr>\r\n		<tr>\r\n			<td><strong>Stain &amp; Odor<br />\r\n			Removal</strong></td>\r\n			<td>Specialized treatments remove<br />\r\n			tough stains and odors<br />\r\n			effectively.</td>\r\n			<td>Home solutions may not work<br />\r\n			well; excessive water use can<br />\r\n			worsen odors.</td>\r\n		</tr>\r\n		<tr>\r\n			<td><br />\r\n			<strong>Carpet<br />\r\n			Longevity</strong></td>\r\n			<td>Helps maintain carpet quality and<br />\r\n			extends lifespan.</td>\r\n			<td>Overuse of detergent or water<br />\r\n			may cause fiber damage.</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<h2>You Choose DIY Carpet Cleaning: When?</h2>\r\n\r\n<p>DIY carpet cleaning works for small stains and regular maintenance. It is a good choice<br />\r\nif:</p>\r\n\r\n<ul>\r\n	<li>You have to clean up minor spills right away.</li>\r\n	<li>You only need surface cleaning and vacuum frequently.</li>\r\n	<li>For lightly cleaning, you are looking for an economical solution.</li>\r\n</ul>\r\n\r\n<p>However, DIY cleaning may not be enough for deep stains, pet odors, or long-term dirt<br />\r\nbuildup.</p>\r\n\r\n<h2>You Choose Professional Carpet Cleaning: When?</h2>\r\n\r\n<p>Professional carpet cleaning is best when:</p>\r\n\r\n<ul>\r\n	<li>Your family members have asthma or allergies.</li>\r\n	<li>Your carpet has deep stains that won&#39;t go away.</li>\r\n	<li>You have pets, and there are urine or pet hair stains.</li>\r\n	<li>You want a deep clean that works long lasting.</li>\r\n	<li>If you need quickly dry techniques that avoid the growth of mold.</li>\r\n</ul>\r\n\r\n<p>Professionals use powerful equipment and safe cleaning products that protect your<br />\r\nhome and carpet.</p>\r\n\r\n<h2>Final Decision, Which One is Better?</h2>\r\n\r\n<p>Are you want a quick and budget friendly option? DIY carpet cleaning is a good<br />\r\ntemporary solution. However, if you want a deep clean, stain removal, and long lasting<br />\r\nresults. Professional carpet cleaning is the better choice.<br />\r\nYou can find us as a reputable company. Because we supply steam cleaning,<br />\r\nenvironmentally friendly carpet cleaning, and deep carpet cleaning services. Your<br />\r\ncarpets will smell fantastic, look brand new, and last longer.</p>\r\n\r\n<h2>Need Professional Carpet Cleaning?</h2>\r\n\r\n<p>Call us now if you are looking for reasonably priced carpet cleaning in the United Arab<br />\r\nEmirates. We offer carpet cleaning services the same day. We also promise that your<br />\r\ncarpets are hygienic and flawless.</p>', '2025-03-06 02:56:21', '2025-05-13 04:41:08'),
(6, 'A Guide to Carpet Cleaning in Dubai - Keep Your Carpets Fresh & Hygienic', 'a-guide-to-carpet-cleaning-in-dubai-keep-your-carpets-fresh-hygienic', '1747225547_DeWatermark.ai_1747134165310.png', '<p>Is your carpet starting to look dull and worn out? Living in Dubai means dealing with dust, sand,<br />\r\nand humidity, which can quickly make carpets dirty. Regular vacuuming helps, but it doesn&rsquo;t<br />\r\nremove deep-seated dirt, allergens, and bacteria. That&rsquo;s why professional carpet cleaning is<br />\r\nessential!<br />\r\nAt CarpetCleaner, we specialize in deep cleaning carpets to restore their freshness and extend<br />\r\ntheir lifespan. In this guide, we will cover everything you need to know about carpet cleaning in Dubai, including methods, costs, and benefits. Keep reading to discover how you can maintain spotless, hygienic carpets effortlessly.</p>\r\n\r\n<h2>Why Professional Carpet Cleaning is essential in Dubai?</h2>\r\n\r\n<p>Dubai&rsquo;s climate presents unique challenges for carpet maintenance. Here&rsquo;s why hiring<br />\r\nprofessionals like <strong>CarpetCleaner </strong>is the best choice:</p>\r\n\r\n<ul>\r\n	<li><strong>Dust &amp; Sand Accumulation:</strong> Frequent dust storms lead to fine dust and sand settling deep in carpet fibers, causing allergies and breathing issues.</li>\r\n	<li><strong>Humidity &amp; Mold Growth:</strong> The high humidity in Dubai creates the perfect breeding ground for mold and mildew.</li>\r\n	<li><strong>Stubborn Stains &amp; Odors:</strong> Spills, pet accidents, and food stains can leave permanent marks and unpleasant smells.</li>\r\n	<li><strong>Wear &amp; Tear:</strong> High foot traffic flattens carpet fibers, making them look old and lifeless.</li>\r\n</ul>\r\n\r\n<p>Our expert cleaning services ensure your carpets stay fresh, hygienic, and long-lasting.</p>\r\n\r\n<h2>Carpet Cleaning Methods in Dubai</h2>\r\n\r\n<p>At CarpetCleaner, we use advanced techniques to clean carpets thoroughly.<br />\r\n<strong>Here are the most popular methods:</strong></p>\r\n\r\n<h3>Steam Cleaning (Hot Water Extraction)</h3>\r\n\r\n<ul>\r\n	<li>\r\n	<p>Deep cleans carpets by injecting hot water and cleaning solutions.</p>\r\n	</li>\r\n	<li>Removes dirt, allergens, and bacteria effectively.</li>\r\n	<li>Ideal for homes with kids, pets, or allergy sufferers.</li>\r\n</ul>\r\n\r\n<h3>Carpet Shampooing</h3>\r\n\r\n<ul>\r\n	<li>A foamy cleaning solution is scrubbed into the carpet and then vacuumed.</li>\r\n	<li>Effective for tackling deep stains and heavy dirt buildup.</li>\r\n	<li>Best for high-traffic areas like offices and commercial spaces.</li>\r\n</ul>\r\n\r\n<h3>Dry Cleaning</h3>\r\n\r\n<ul>\r\n	<li>Uses special powder to absorb dirt without water.</li>\r\n	<li>No drying time required.</li>\r\n	<li>Best for delicate carpets or spaces needing quick cleaning.</li>\r\n</ul>\r\n\r\n<h3>Eco-Friendly Cleaning</h3>\r\n\r\n<ul>\r\n	<li>Uses biodegradable, non-toxic solutions.</li>\r\n	<li>Safe for kids, pets, and allergy sufferers.</li>\r\n	<li>A great choice for homeowners who prefer chemical-free cleaning.</li>\r\n</ul>\r\n\r\n<p>Our experts assess your carpet type and recommend the best method for optimal results.</p>\r\n\r\n<h2>Carpet Cleaning Costs in Dubai</h2>\r\n\r\n<p>Carpet cleaning prices vary based on size, method, and dirt level.<br />\r\n<span style=\"font-size:18px\"><strong>Here&rsquo;s a general pricing guide:</strong></span></p>\r\n\r\n<table border=\"1\" cellpadding=\"1\" cellspacing=\"1\" style=\"width:500px\">\r\n	<tbody>\r\n		<tr>\r\n			<td><strong>Carpet Size </strong></td>\r\n			<td><strong>Estimated Cost (AED)</strong></td>\r\n		</tr>\r\n		<tr>\r\n			<td>Small (up to 5 sqm)</td>\r\n			<td>100 &ndash; 150 AED</td>\r\n		</tr>\r\n		<tr>\r\n			<td>Medium (5 &ndash; 10 sqm)</td>\r\n			<td>150 &ndash; 250 AED</td>\r\n		</tr>\r\n		<tr>\r\n			<td>Large (10 &ndash; 20 sqm)</td>\r\n			<td>250 &ndash; 400 AED</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<h3>&nbsp;</h3>\r\n\r\n<h3>Factors That Affect Cost:</h3>\r\n\r\n<ul>\r\n	<li><strong>Carpet Material:</strong> Wool, silk, and delicate materials require extra care.</li>\r\n	<li><strong>Cleaning Type:</strong> Deep cleaning and stain removal may cost more than regular maintenance.</li>\r\n	<li><strong>Additional Services: </strong>Deodorizing, stain protection, and eco-friendly options may have extra charges.</li>\r\n</ul>\r\n\r\n<p>At <strong>CarpetCleaner</strong>, we offer affordable, transparent pricing with no hidden fees. Investing in<br />\r\nprofessional cleaning saves money by extending your carpet&rsquo;s lifespan and improving indoor air&nbsp;quality.</p>\r\n\r\n<h2>Benefits of Hiring CarpetCleaner for Your Carpet Cleaning Needs</h2>\r\n\r\n<h3><strong>CarpetCleaner comes with multiple benefits, some are here:</strong></h3>\r\n\r\n<h3>1. Improved Air Quality</h3>\r\n\r\n<p>Carpets trap dust, allergens, and bacteria. Our deep cleaning process eliminates these<br />\r\ncontaminants, ensuring fresher indoor air.</p>\r\n\r\n<h3>2. Longer Carpet Lifespan</h3>\r\n\r\n<p>Regular deep cleaning prevents dirt buildup and fiber damage, keeping carpets looking new for years.</p>\r\n\r\n<h3>3. Effective Stain &amp; Odor Removal</h3>\r\n\r\n<p>We use advanced cleaning techniques to remove even the toughest stains and odors from food, pets, and spills.</p>\r\n\r\n<h3>4. Mold &amp; Bacteria Prevention</h3>\r\n\r\n<p>Dubai&rsquo;s humid climate can encourage mold growth in carpets. Our cleaning process eliminates moisture, reducing health risks.</p>\r\n\r\n<h3>5. Saves Time &amp; Effort</h3>\r\n\r\n<p>DIY carpet cleaning can be exhausting and ineffective. Our professional service saves you time while delivering superior results.</p>\r\n\r\n<h3>6. Enhanced Appearance</h3>\r\n\r\n<p>A freshly cleaned carpet brightens up any space, making it look more inviting and comfortable.</p>\r\n\r\n<h2>How to Choose the Best Carpet Cleaning Service in Dubai?</h2>\r\n\r\n<p>Finding the right carpet cleaning company is essential for quality results.</p>\r\n\r\n<h3>Here&rsquo;s what to consider:</h3>\r\n\r\n<ul>\r\n	<li><strong>Check Reviews &amp; Ratings: </strong>Read customer feedback to ensure excellent service.</li>\r\n	<li><strong>Ask About Cleaning Methods:</strong> Choose a company that offers various cleaning techniques for different carpet types.</li>\r\n	<li><strong>Compare Prices:</strong> Get quotes from multiple providers and ensure transparency in pricing.</li>\r\n	<li><strong>Look for Experience &amp; Certifications:</strong> A company with years of experience and proper certifications is more reliable.</li>\r\n	<li><strong>Ensure Insurance &amp; Guarantees:</strong> Opt for a company that offers service guarantees and insurance coverage for damages.</li>\r\n	<li><strong>Eco-Friendly Options:</strong> If you prefer non-toxic cleaning, ask if they use biodegradable products.</li>\r\n</ul>\r\n\r\n<p>At <strong>CarpetCleaner, </strong>we meet all these criteria, ensuring high quality service and customer<br />\r\nsatisfaction.</p>\r\n\r\n<h3>Conclusion</h3>\r\n\r\n<p>Keeping your carpets clean is essential for a healthy and stylish home. In Dubai, dust, humidity, and daily foot traffic make regular carpet maintenance a must.</p>\r\n\r\n<p>Whether you need deep cleaning, stain removal, or a quick refresh, CarpetCleaner has got you covered. Our expert team ensures your carpets stay fresh, hygienic, and long lasting.</p>\r\n\r\n<p><strong>Book your carpet cleaning service today with CarpetCleaner and enjoy a cleaner,<br />\r\nhealthier home.</strong></p>', '2025-03-07 00:23:40', '2025-05-14 07:25:47'),
(7, 'Pet Stains & Odor Removal: Best  Carpet Cleaning Methods', 'pet-stains-odor-removal-best-carpet-cleaning-methods', '1747129346_male-painter-overalls-doing-his-work-car-shop.jpg', '<p>Are you dealing with tenacious pet stains and lingering odors? It&#39;s not just you. Pets are belovedvmembers of the family, still mishaps happen from time to time. Pet stains can get deeply intovcarpet fibers and result in damage over time and offensive odors if they are not immediately andvproperly removed. Our specialty at CarpetCleaner is providing expert carpet cleaning servicesvthat remove all of pet stains and smells, leaving your carpets smelling clean and new.Our teamwill look at the best carpet cleaning steps, in this post, you know how we keep your house free of smell and spots.</p>\r\n\r\n<h2>Why Pet Stains and Odors Are a Problem?</h2>\r\n\r\n<p>The bacteria, proteins, and acids found in pet pee, feces, and vomit can harm carpet fibers. And also these leave behind smells that are offensive. These stains may boost the growth of<br />\r\nbacteria and even attract pets to continuously mark the same area if they are not removed. Our professional cleaning solutions remove these stubborn stains and smells, returning your carpets to their pre damage state.</p>\r\n\r\n<h2>Best Carpet Cleaning Methods for Pet Stains &amp; Odors</h2>\r\n\r\n<h3>Blot the Stain Immediately</h3>\r\n\r\n<p>Wipe the area as soon as possible with a paper towel or clean cloth. To prevent the stain from<br />\r\nsinking more thoroughly into the carpet fibers, avoid rubbing. To absorb as much liquid as<br />\r\npossible before using cleaning products, use a towel that is absorbent.</p>\r\n\r\n<h3>Vinegar and Baking Soda Solution</h3>\r\n\r\n<ul>\r\n	<li>Using a spray bottle, combine equal parts white vinegar and water.</li>\r\n	<li>Let it sit for five to ten minutes after applying it to the afflicted area.</li>\r\n	<li>After wiping the stain off with a fresh towel, cover the area with baking soda.</li>\r\n	<li>Vacuum up the residue when it has dried. Smells are naturally reduced with this procedure.</li>\r\n</ul>\r\n\r\n<h3>Deep Cleaning Enzyme Based Cleaners</h3>\r\n\r\n<p>Enzyme cleaners remove odors from pet pee by breaking down the proteins in it. Before<br />\r\nblotting, let the stain sit for the necessary amount of time after using an enzyme based cleaning. For deep penetration into the padding and carpet fibers, these cleansers are perfect.</p>\r\n\r\n<h3>Hydrogen Peroxide and Dish Soap Mixture</h3>\r\n\r\n<ul>\r\n	<li>While we are killing microorganisms that cause odors, a solution of hydrogen peroxide, and dish soap can help remove tough stains.</li>\r\n	<li>For optimal effects, apply the mixture to the stain, allow it to sit at the stain, and then blot with a new and clean cloth.</li>\r\n</ul>\r\n\r\n<h3>Cleaning Stubborn Stains with Steam</h3>\r\n\r\n<p>Steam washing with pet safe detergent helps get the removal of deep set stains while also<br />\r\ndestroying bacteria and smells. Maintaining a clean and fresh carpet requires routine steam<br />\r\ncleaning.</p>\r\n\r\n<h3>Professional Carpet Cleaning Services</h3>\r\n\r\n<p>If home treatments fail, let our professional carpet cleaning technicians tackle the task at hand. You can get clear of even the most stubborn pet stains and smells. CarpetCleaner uses<br />\r\ninnovative techniques and industrial grade cleaning chemicals. Our deep cleaning process<br />\r\nguarantees that your carpets will last longer and look and smell better.</p>\r\n\r\n<h3>Why Choose CarpetCleaner for Pet Stain and Smell Removal?</h3>\r\n\r\n<ul>\r\n	<li><strong>Professional Cleaning Solutions:</strong> Safe and efficient stain removal with specialized, accommodating to pets cleaning solutions.</li>\r\n	<li><strong>Advanced Equipment: </strong>Strong machines for thorough cleaning and durable outcomes.</li>\r\n	<li><strong>Trained Professionals:</strong> A knowledgeable team that restores carpets using the best methods.</li>\r\n	<li><strong>Environmentally Friendly Solutions:</strong> Harmless, accommodating to families, items that don&#39;t harm the environment.</li>\r\n	<li><strong>Satisfaction Guaranteed: </strong>We promise to make your carpets clean and fresh. Your<br />\r\n	complete satisfaction is guaranteed.</li>\r\n</ul>\r\n\r\n<h3>Tips for Maintaining a Clean Carpet with Pets</h3>\r\n\r\n<p>Vacuuming frequently reduces allergies and odors by preventing the accumulation of hair and<br />\r\ndander. Carpet wear can be reduced in pet areas that see a lot of traffic by using area rugs. By<br />\r\nremoving allergens and germs from the air. A room air purifier can also help reduce pet odors. Continuous carpet health and hygiene are ensured by scheduling regular expert cleanings.</p>\r\n\r\n<h3>Preventing Future Pet Stains</h3>\r\n\r\n<ul>\r\n	<li>To prevent stains and odors, train pets to use specified areas.</li>\r\n	<li>Apply the deterring carpet sprays.</li>\r\n	<li>Schedule frequent professional cleanings, and clear up accidents promptly.</li>\r\n	<li>Clean up accidents immediately to prevent deep penetration of stains and odors.</li>\r\n</ul>\r\n\r\n<h3>Conclusion</h3>\r\n\r\n<p>Pet odors and stains can be difficult to remove. But you can maintain the fresh appearance and freshness of your carpets. We are always here to help you with our professional carpet cleaning services. Quick action is essential to avoiding permanent damage, whether you choose to use these techniques yourself or hire our highly trained employees. For the best pet stain and odor removal services and to experience a cleaner, fresher home, get in touch with CarpetCleaner right now.</p>\r\n\r\n<h3>Get in Touch with us Today!</h3>\r\n\r\n<p>Call CarpetCleaner today to make an appointment and enjoy the highest quality in pet stain andodor removal. We know how difficult it can be to keep your home friendly to pets. Our expertstaff is here to help you.</p>', '2025-03-07 01:38:48', '2025-05-13 04:42:26'),
(8, 'Dubai’s Best Carpet Cleaning Service:  Remove Carpet Stains', 'dubais-best-carpet-cleaning-service-remove-carpet-stains', '1747225565_pngtree-worker-using-carpet-washing-machine-in-dry-cleaning-photo-image_39718456.jpg', '<p>Carpets make our homes and workplaces more aesthetically pleasing. Due to this appearance,<br />\r\nwe feel welcoming. However, we know that over time, they also draw dirt and stains.<br />\r\nProfessional carpet cleaning services are essential to keeping carpets clean in Dubai. Because<br />\r\ndust may harm their condition. In this, we analyze how the best carpet cleaning service in<br />\r\nDubai. And how they can efficiently remove common carpet stains.</p>\r\n\r\n<h2>Why Choose Professional Carpet Cleaning in Dubai?</h2>\r\n\r\n<p>As we know, many homeowners try DIY carpet cleaning solutions. But also this is true that<br />\r\nprofessional services produce better and more durable results. To keep carpets looking new<br />\r\nand free of stains, the top carpet cleaning service in Dubai uses advanced techniques and best<br />\r\nsupplies.</p>\r\n\r\n<h3>Here&rsquo;s why professional cleaning is the best choice:</h3>\r\n\r\n<p><strong>Deep Cleaning:</strong> It may remove dirt, allergies, and tough stains.<br />\r\n<strong>Environmentally Friendly Products:</strong> This is not harmful to pets or children.<br />\r\n<strong>Quick Drying Methods:</strong> stop the growth of mold and mildew.<br />\r\n<strong>Expertise to use Equipment:</strong> Handles different carpet materials with care.</p>\r\n\r\n<h2>Common Carpet Stains and How Experts Remove Them</h2>\r\n\r\n<h3>1. Tea and Coffee Stain</h3>\r\n\r\n<p>Stains from coffee and tea happen frequently in homes and offices. If you don&#39;t act quickly<br />\r\naway, these stains may become tough to remove. Professional carpet cleaners are using steam<br />\r\ncleaning and stain removal strategies. It helps remove out the stain and restore the carpet&#39;s<br />\r\nnewly formed appearance.</p>\r\n\r\n<h3>2. Pet Stains and Odors</h3>\r\n\r\n<p>Pet stains leave behind offensive smells, as well as discoloring carpets. The best carpet<br />\r\ncleaning services in Dubai employ enzyme based methods to remove odors and erase stains,<br />\r\nleaving your house smelling clean and fresh.</p>\r\n\r\n<h3>3. Wine and Juice Stains</h3>\r\n\r\n<p>Drinks such as fruit juice and red wine can leave permanent stains if not cleaned properly at the time. Professionals use thorough cleaning processes and a particular stain remover to remove this rigid stain without damaging the carpet fibers.</p>\r\n\r\n<h3>4. Dirt and Mud Stains</h3>\r\n\r\n<p>The sandy climate of Dubai makes carpets easy targets for mud and germ growth. To remove<br />\r\ndeeply embedded grime and bring back the brightness of carpets. Because professional<br />\r\ncleaners utilize vacuuming, steam cleaning, and shampooing methods.</p>\r\n\r\n<h3>5. Ink and Paint Stains</h3>\r\n\r\n<p>Spills of paint and ink are difficult to clean up, especially on lighter in color carpets. Experts in carpet cleaning apply the use of solvent solutions that remove paint and ink stains without<br />\r\ncausing more damage.</p>\r\n\r\n<h2>How Frequently Is a Professional Carpet Cleaning Necessary?</h2>\r\n\r\n<p>Experts suggest having your carpet professionally cleaned every 6 to 12 months. This cleaning keep it looking fresh and clean. To avoid allergens and tough stains, households with kids, pets, or heavy foot traffic should think about cleaning more frequently.</p>\r\n\r\n<h3>Conclusion</h3>\r\n\r\n<p>The top carpet cleaning service in Dubai offers different methods to remove common carpet<br />\r\nstains. Professional cleaners utilize advanced techniques to return carpets to their neat<br />\r\ncondition. It will remove whatever damage on your carpet, it&#39;s from dirt building up, pet<br />\r\ndisasters, or coffee spills. Frequent professional cleaning prolongs the life of your carpets, improves their beauty, and creates a healthier interior atmosphere. For the greatest carpet<br />\r\ncleaning results in Dubai, rely on experts who have the expertise and the best tool. These can<br />\r\nmake your carpets free of smell and clean.<br />\r\nContact us today for a free consultation, and give your carpets the care they deserve.</p>', '2025-03-07 01:49:10', '2025-05-14 07:26:05');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_type` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `time_slot` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `message` text NOT NULL,
  `service_names` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `payment_type`, `date`, `time_slot`, `name`, `email`, `phone`, `address`, `message`, `service_names`, `status`, `created_at`, `updated_at`) VALUES
(1, 'CashonDelivery', '2025-05-14', '8am-11am', 'PERSIAN CARPET CLEANING', 'ehsan@gmail.com', '324', 'dgf', 'dgf', 'persian', '0', '2025-05-10 06:20:32', '2025-05-10 06:20:32'),
(2, 'CashonDelivery', '2025-05-14', '8am-11am', 'PERSIAN CARPET CLEANING', 'ehsan@gmail.com', '324', 'dgf', 'dgf', 'persian', '0', '2025-05-10 06:21:43', '2025-05-10 06:21:43'),
(3, 'CashonDelivery', '2025-05-14', '8am-11am', 'PERSIAN CARPET CLEANING', 'ehsan@gmail.com', '324', 'dgf', 'dgf', 'persian', '0', '2025-05-10 06:23:34', '2025-05-10 06:23:34'),
(28, 'CashonDelivery', '2015-12-25', '4pm-7pm', 'Fredericka Bonner', 'tiximeqico@mailinator.com', '+1 (265) 452-7731', 'Quia officia delectu', 'Dicta nihil sed sunt', '\"[\\\"PERSIAN CARPET CLEANING\\\",\\\"Carpet repair & restoration\\\"]\"', '0', '2025-05-12 05:58:29', '2025-05-12 05:58:29'),
(29, 'Online', '2019-03-29', '4pm-7pm', 'Nathaniel Navarro', 'hohu@mailinator.com', '+1 (428) 794-6232', 'Voluptate aut quidem', 'Tempore ipsa irure', '\"[\\\"RUG CLEANING SERVICES\\\",\\\"PERSIAN CARPET CLEANING\\\"]\"', '0', '2025-05-12 06:02:48', '2025-05-12 06:02:48'),
(30, 'Online', '2019-03-29', '4pm-7pm', 'Nathaniel Navarro', 'hohu@mailinator.com', '+1 (428) 794-6232', 'Voluptate aut quidem', 'Tempore ipsa irure', '\"[\\\"RUG CLEANING SERVICES\\\",\\\"PERSIAN CARPET CLEANING\\\"]\"', '0', '2025-05-12 06:11:44', '2025-05-12 06:11:44'),
(31, 'Online', '2019-03-29', '4pm-7pm', 'Nathaniel Navarro', 'hohu@mailinator.com', '+1 (428) 794-6232', 'Voluptate aut quidem', 'Tempore ipsa irure', '\"[\\\"RUG CLEANING SERVICES\\\",\\\"PERSIAN CARPET CLEANING\\\"]\"', '1', '2025-05-12 06:14:16', '2025-05-12 07:07:21'),
(32, 'CashonDelivery', '2025-05-15', '12pm-3pm', 'Ehsan', 'supervisor@laundryservice.ae', '234', 'dfasd', 'asdas', '\"[\\\"RUG CLEANING SERVICES\\\",\\\"PERSIAN CARPET CLEANING\\\"]\"', '0', '2025-05-15 07:49:26', '2025-05-15 07:49:26'),
(33, 'CashonDelivery', '2025-05-15', '12pm-3pm', 'ehsan', 'admin@admin.com', '03030', 'dasfds', 'AS', '\"[\\\"PERSIAN CARPET CLEANING\\\",\\\"Carpet Deep Cleaning & Washing\\\"]\"', '0', '2025-05-15 07:52:00', '2025-05-15 07:52:00'),
(34, 'CashonDelivery', '2025-05-15', '12pm-3pm', 'ehsan', 'admin@admin.com', '03030', 'dasfds', 'AS', '\"[\\\"PERSIAN CARPET CLEANING\\\",\\\"Carpet Deep Cleaning & Washing\\\"]\"', '0', '2025-05-15 07:54:15', '2025-05-15 07:54:15'),
(35, 'CashonDelivery', '2025-05-15', '12pm-3pm', 'ehsan', 'admin@admin.com', '1435', 'sdaf', 'ASD', '\"[\\\"PERSIAN CARPET CLEANING\\\",\\\"RUG CLEANING SERVICES\\\"]\"', '0', '2025-05-15 07:54:38', '2025-05-15 07:54:38'),
(36, 'CashonDelivery', '2025-05-15', '12pm-3pm', 'ehsan', 'admin@admin.com', '1435', 'sdaf', 'ASD', '\"[\\\"PERSIAN CARPET CLEANING\\\",\\\"RUG CLEANING SERVICES\\\"]\"', '0', '2025-05-15 07:58:44', '2025-05-15 07:58:44'),
(37, 'CashonDelivery', '2025-05-01', '8am-11am', 'PERSIAN CARPET CLEANING', 'admin@admin.com', '2341', 'sdaf', 'fvtgbyhnujm', '\"[\\\"PERSIAN CARPET CLEANING\\\",\\\"Carpet Deep Cleaning & Washing\\\"]\"', '0', '2025-05-15 08:00:52', '2025-05-15 08:00:52'),
(38, 'CashonDelivery', '1972-02-21', '8am-11am', 'Quentin Salazar', 'fodulikano@mailinator.com', '+1 (118) 733-9089', 'Incidunt ipsa labo', 'In molestias cupidat', '\"[\\\"Carpet repair & restoration\\\"]\"', '0', '2025-05-15 08:02:05', '2025-05-15 08:02:05'),
(39, 'CashonDelivery', '2000-10-13', '12pm-3pm', 'Winifred Poole', 'muqicutag@mailinator.com', '+1 (214) 126-8711', 'Laudantium reprehen', 'Id voluptatem itaque', '\"[\\\"RUG CLEANING SERVICES\\\",\\\"PERSIAN CARPET CLEANING\\\"]\"', '0', '2025-05-15 08:04:56', '2025-05-15 08:04:56');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `message` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `message`, `created_at`, `updated_at`) VALUES
(1, NULL, 'admin@admin.com', 'weq', '2025-05-15 07:29:32', '2025-05-15 07:29:32'),
(2, NULL, 'laravelmetadigital323@gmail.com', 'SA', '2025-05-15 07:30:17', '2025-05-15 07:30:17'),
(3, 'ehsan', 'admin@admin.com', 'asA', '2025-05-15 07:33:36', '2025-05-15 07:33:36'),
(4, 'ehsan', 'admin@admin.com', 'c\\z\\x', '2025-05-15 08:06:38', '2025-05-15 08:06:38'),
(5, 'ehsan', 'ehsan@gmail.com', 'sadfasd', '2025-05-15 08:08:17', '2025-05-15 08:08:17'),
(6, 'PERSIAN CARPET CLEANING', 'admin@admin.com', 'ASASa', '2025-05-15 08:08:38', '2025-05-15 08:08:38'),
(7, 'PERSIAN CARPET CLEANING', 'supervisor@laundryservice.ae', 'l,', '2025-05-15 08:10:41', '2025-05-15 08:10:41'),
(8, 'PERSIAN CARPET CLEANING', 'ehsan@gmail.com', ';l.;', '2025-05-15 08:11:26', '2025-05-15 08:11:26'),
(9, 'Carpet Deep Cleaning & Washing', 'admin@admin.com', 'i', '2025-05-15 08:13:38', '2025-05-15 08:13:38'),
(10, 'Carpet Deep Cleaning & Washing', 'admin@admin.com', 'vghv', '2025-05-15 08:14:58', '2025-05-15 08:14:58');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(28, '0001_01_01_000000_create_users_table', 1),
(29, '0001_01_01_000001_create_cache_table', 1),
(30, '0001_01_01_000002_create_jobs_table', 1),
(31, '2023_08_23_145151_create_admins_table', 1),
(32, '2023_08_23_145318_create_admin_password_resets_table', 1),
(33, '2023_08_23_145414_create_admin_profiles_table', 1),
(34, '2025_02_17_124811_create_bookings_table', 1),
(35, '2025_02_18_113125_create_prices_table', 1),
(36, '2025_03_04_110913_create_promotions_table', 1),
(37, '2025_03_04_110913_create_blogs_table', 2),
(38, '2025_03_04_110913_create_contacts_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prices`
--

CREATE TABLE `prices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `points` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `prices`
--

INSERT INTO `prices` (`id`, `name`, `price`, `points`, `created_at`, `updated_at`) VALUES
(6, 'Carpet Deep Cleaning & Washing', 20.00, '<html>\n<head>\n	<title></title>\n</head>\n<body>\n<ul>\n	<li>Only machine made carpets</li>\n	<li>Free pick-up &amp; delivery</li>\n	<li>Washing using industrial carpet cleaning machine</li>\n	<li>Minimum order AED 100</li>\n</ul>\n</body>\n</html>', '2025-05-09 06:58:17', '2025-05-09 06:58:17'),
(7, 'PERSIAN CARPET CLEANING', 150.00, '<html>\r\n<head>\r\n	<title></title>\r\n</head>\r\n<body>\r\n<ul>\r\n	<li>Hand made carpet cleaning</li>\r\n	<li>Free pick-up &amp; delivery</li>\r\n</ul>\r\n</body>\r\n</html>', '2025-05-09 07:22:46', '2025-05-09 07:22:46'),
(8, 'RUG CLEANING SERVICES', 20.00, '<html>\r\n<head>\r\n	<title></title>\r\n</head>\r\n<body>\r\n<ul>\r\n	<li>Only machine made rugs</li>\r\n	<li>Free pick-up &amp; delivery</li>\r\n	<li>Minimum order AED 100</li>\r\n</ul>\r\n</body>\r\n</html>', '2025-05-09 07:23:45', '2025-05-09 07:23:45'),
(9, 'Carpet repair & restoration', 149.00, '<html>\r\n<head>\r\n	<title></title>\r\n</head>\r\n<body>\r\n<ul>\r\n	<li>Persian master with 30+ years experience</li>\r\n	<li>FREE pick up &amp; delivery</li>\r\n	<li>Return back in 10 days</li>\r\n</ul>\r\n</body>\r\n</html>', '2025-05-09 07:24:42', '2025-05-09 07:24:42');

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `video_path` varchar(255) DEFAULT NULL,
  `redirect_link` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions` (`id`, `image`, `video_path`, `redirect_link`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'promotion_images/TiumX9oX5NZCzeVizDym7AoCN8A9mf1SXfWzWuk5.jpg', NULL, 'https://www.google.com/', 0, '2025-03-05 03:46:02', '2025-05-13 05:59:20');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `admin_password_resets`
--
ALTER TABLE `admin_password_resets`
  ADD KEY `admin_password_resets_email_index` (`email`);

--
-- Indexes for table `admin_profiles`
--
ALTER TABLE `admin_profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `prices`
--
ALTER TABLE `prices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_profiles`
--
ALTER TABLE `admin_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `prices`
--
ALTER TABLE `prices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
