-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 26, 2026 at 03:44 AM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u258563636_Wolf24226`
--
CREATE DATABASE IF NOT EXISTS `u258563636_Wolf24226` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `u258563636_Wolf24226`;

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

DROP TABLE IF EXISTS `addresses`;
CREATE TABLE `addresses` (
  `addresse_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `omara` text DEFAULT NULL,
  `st` text DEFAULT NULL,
  `manteka` text DEFAULT NULL,
  `shipping_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `setting_id` bigint(20) UNSIGNED DEFAULT NULL,
  `admin_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `pass` varchar(255) DEFAULT NULL,
  `vlcod` varchar(255) DEFAULT NULL,
  `onlin` int(2) DEFAULT NULL,
  `shoo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `setting_id`, `admin_name`, `email`, `phone`, `img`, `pass`, `vlcod`, `onlin`, `shoo`, `created_at`, `updated_at`) VALUES
(4, NULL, 'htm and ahq', 'admin@admin.com', '01022891264', '1716302655-logo.png', 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, 1, '1', '2024-02-27 11:58:03', '2025-10-08 21:10:31'),
(6, NULL, 'المستخدم الاول', 'user1@g.co', '01012475834', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, 0, '1', NULL, '2024-03-22 23:23:22');

-- --------------------------------------------------------

--
-- Table structure for table `babs`
--

DROP TABLE IF EXISTS `babs`;
CREATE TABLE `babs` (
  `bab_id` bigint(20) UNSIGNED NOT NULL,
  `cat_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `describe` text DEFAULT NULL,
  `kyword` longtext DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `text` longtext DEFAULT NULL,
  `cost` varchar(255) DEFAULT NULL,
  `le` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `babs`
--

INSERT INTO `babs` (`bab_id`, `cat_id`, `title`, `describe`, `kyword`, `name`, `text`, `cost`, `le`, `url`, `img`, `is_active`, `created_at`, `updated_at`) VALUES
(45, 25, 'اشتراكات wolf station- iptv premium', 'يوفر wolf station اشتراكات بريميوم حيث تكون بجودة اعلى من العاديه و بدون تأخير حيث انه يسمح لك بمتابعه قنوات اكثر و افلام اكثر و مع ضماننا الذهبي الذي يضمن لك حقك', 'iptv premium smart iptv premium iptv premium 4k اشتراك evdtv بريميوم ip tv premium iptv 4k premium iptv premium server best iptv premium premium tv iptv iptv premium m3u smarters pro premium smarters player lite premium متجر بريميوم iptv buy iptv premium iptv pro premium smarters player premium iptv premium free tivimate pro m3u premium premium iptv 4k smarters iptv premium bein sport premium 1 m3u bein sport premium iptv dream4k premium gogo premium iptv', 'بريميوم iptv', '**IPTV بريميوم** هو نظام لبث التلفزيون الرقمي يستخدم شبكات بروتوكول الإنترنت (IP) لتوصيل قنوات التلفزيون والمحتوى للمشاهدين. يتم تشفير محتوى التلفزيون إلى حزم IP ثم يتم نقلها عبر اتصالات الإنترنت عالية السرعة إلى أجهزة المشاهدين⁴. \r\n\r\nالاشتراكات **بريميوم IPTV** توفر مجموعة واسعة من القنوات، بما في ذلك القنوات الرياضية والعربية والعالمية بلغات متعددة. يمكن للمشتركين الاستمتاع بمشاهدة الأفلام والمسلسلات والبرامج التلفزيونية بأفضل جودة وبأسعار تنافسية²³.\r\n يُفضل الحصول على **اشتراك مدفوع** للاستفادة الكاملة من IPTV بريميوم. هذه الاشتراكات توفر مجموعة واسعة من القنوات والمحتوى بجودة عالية، بما في ذلك القنوات الرياضية والأفلام والبرامج التلفزيونية¹. يمكنك البحث عن مزود خدمة IPTV بريميوم واختيار الخطة التي تناسب احتياجاتك وميزانيتك²³.\r\nاشتراكات IPTV العادية توفر لك إمكانية مشاهدة مجموعة واسعة من القنوات التلفزيونية عبر الإنترنت بدلاً من الاعتماد على البث التقليدي. إليك بعض المميزات الأساسية لهذه الاشتراكات:\r\n\r\n1. **تنوع القنوات**: تشمل اشتراكات IPTV العادية مجموعة كبيرة من القنوات، بما في ذلك القنوات الرياضية، الترفيهية، الإخبارية، والأفلام. يمكنك الوصول إلى قنوات محلية وعالمية بجودة عالية.\r\n\r\n2. **جودة البث**: تتوفر القنوات بجودات مختلفة مثل SD، HD، FHD، وحتى 4K، مما يتيح لك اختيار الجودة التي تناسب سرعة الإنترنت لديك¹.\r\n\r\n3. **المرونة**: يمكنك تشغيل اشتراكات IPTV على مجموعة متنوعة من الأجهزة مثل الشاشات الذكية، الهواتف الذكية، أجهزة الكمبيوتر، وأجهزة الرسيفر¹.\r\n\r\n4. **مكتبات الأفلام والمسلسلات**: بالإضافة إلى القنوات المباشرة، توفر بعض الاشتراكات مكتبات ضخمة من الأفلام والمسلسلات التي يمكنك مشاهدتها عند الطلب¹.\r\n\r\n5. **سهولة التفعيل**: تأتي معظم اشتراكات IPTV مع شروحات واضحة لتفعيل الخدمة على جهازك، مما يجعل العملية سهلة وسريعة¹.\r\n\r\n6. **الدعم الفني**: توفر العديد من خدمات IPTV دعمًا فنيًا على مدار الساعة لمساعدتك في حال واجهت أي مشاكل¹.', NULL, NULL, 'بريميوم iptv', '1730112765-Screenshot 2024-10-28 134958.png', 1, '2024-07-17 22:14:40', '2025-11-24 22:28:45'),
(48, 25, 'اشتراكات  iptv عادي - wolf station', 'اشتراكات iptv العاديه في wolf staton هي عباره عن اشتراكات بسعر اقل من الاسواق ويختلف عن البريميوم بأنه جودته اقل من البريميوم لكن ليست  رديئه', 'iptv iptv smarters pro iptv smarters iptv smarter pro best iptv iptv box iptv subscription iptv stream smart iptv iptv service iptv providers iptv github best iptv for firestick 2022 ip tv box xtream iptv smarters iptv best iptv service flix iptv buy iptv iptv m3u github iptv free iptv iptv 4k formuler z11 pro max premium iptv', 'iptv عادي', 'اشتراكات IPTV العادية توفر لك إمكانية مشاهدة مجموعة واسعة من القنوات التلفزيونية عبر الإنترنت بدلاً من الاعتماد على البث التقليدي. إليك بعض المميزات الأساسية لهذه الاشتراكات:\r\n\r\n1. **تنوع القنوات**: تشمل اشتراكات IPTV العادية مجموعة كبيرة من القنوات، بما في ذلك القنوات الرياضية، الترفيهية، الإخبارية، والأفلام. يمكنك الوصول إلى قنوات محلية وعالمية بجودة عالية.\r\n\r\n2. **جودة البث**: تتوفر القنوات بجودات مختلفة مثل SD، HD، FHD، وحتى 4K، مما يتيح لك اختيار الجودة التي تناسب سرعة الإنترنت لديك¹.\r\n\r\n3. **المرونة**: يمكنك تشغيل اشتراكات IPTV على مجموعة متنوعة من الأجهزة مثل الشاشات الذكية، الهواتف الذكية، أجهزة الكمبيوتر، وأجهزة الرسيفر¹.\r\n\r\n4. **مكتبات الأفلام والمسلسلات**: بالإضافة إلى القنوات المباشرة، توفر بعض الاشتراكات مكتبات ضخمة من الأفلام والمسلسلات التي يمكنك مشاهدتها عند الطلب¹.\r\n\r\n5. **سهولة التفعيل**: تأتي معظم اشتراكات IPTV مع شروحات واضحة لتفعيل الخدمة على جهازك، مما يجعل العملية سهلة وسريعة¹.\r\n\r\n6. **الدعم الفني**: توفر العديد من خدمات IPTV دعمًا فنيًا على مدار الساعة لمساعدتك في حال واجهت أي مشاكل¹.', NULL, NULL, 'iptv عادي', '1723293816-_b0ac1e14-0a6f-4c09-9b1b-1ba6cb95a7e3.jpg', 1, '2024-07-19 09:59:11', '2025-09-28 22:15:00'),
(49, 26, 'إشتراكات أنمي-wolf station', 'الحل المثالي لمشكلة مشاهدة الأنمي، يوفر لكم Wolf Station اشتراك واحد لمتابعة جميع أعمال الأنمي بجودة عالية وبدون إعلانات مزعجة للاستمتاع الكامل دائما. لك.', 'انمي anime x add anime 4up anime add anime com akibanime_store anemi 18 anime * 6 anime 20 anime 2001 com anime 2m anime 4 ever anime 4 up anime 4u anime ahiru anime arabic anime arabic apk anime atchi anime ate anime black apk anime bleach 1 anime blkom anime cloud com anime dragon ball super download anime for appanime dragon ball super super hero one piece my hero academia naruto shippuden dragon ball z bleach naruto chainsaw man anime akira hidive one punch man jujutsu kaisen movie boruto fruits basket one piece film red dragon ball super hero anime merch one piece merch dragon ball super super hero full movie sailor moon anime shirts one piece vans watch anime haikyuu', 'إشتراكات أنمي', 'الأنمي هو نوع من الرسوم المتحركة اليابانية التي تتميز بأسلوبها الفني الفريد وقصصها المتنوعة. يمكن أن تتراوح موضوعات الأنمي من المغامرات والخيال العلمي إلى الرومانسية والدراما. إليك بعض العناصر الأساسية التي تميز الأنمي:\r\n\r\n1. **الرسوم المتحركة**: يتميز الأنمي بأسلوب فني مميز يشمل تصميم الشخصيات، الخلفيات، والألوان الزاهية. الرسوم المتحركة يمكن أن تكون ثنائية الأبعاد أو ثلاثية الأبعاد.\r\n\r\n2. **القصة**: تتنوع قصص الأنمي بشكل كبير. يمكن أن تكون مستوحاة من المانغا (القصص المصورة اليابانية)، الروايات، الألعاب، أو تكون قصص أصلية. القصص غالبًا ما تكون معقدة وتحتوي على تطورات درامية وشخصيات متعددة الأبعاد.\r\n\r\n3. **الشخصيات**: الشخصيات في الأنمي غالبًا ما تكون مميزة ولها تصميمات فريدة. يمكن أن تكون الشخصيات بشرية أو غير بشرية، وغالبًا ما تكون لها خلفيات وقصص شخصية معقدة.\r\n\r\n4. **الموسيقى**: الموسيقى تلعب دورًا كبيرًا في الأنمي، سواء كانت موسيقى تصويرية أو أغاني افتتاحية وختامية. الموسيقى تساعد في تعزيز الجو العام للقصة وتقديم الشخصيات.\r\n\r\n5. **الثقافة**: الأنمي يعكس الكثير من جوانب الثقافة اليابانية، سواء من خلال اللغة، العادات، أو الأماكن. يمكن أن يقدم الأنمي نظرة عميقة على المجتمع الياباني وتقاليده.\r\n\r\n6. **التنوع**: هناك أنواع عديدة من الأنمي، مثل الشونن (للشباب)، الشوجو (للفتيات)، السينين (للبالغين)، والميكا (الروبوتات). كل نوع يستهدف جمهورًا معينًا وله أسلوبه وموضوعاته الخاصة.\r\n\r\nبالطبع! دعنا نتعمق أكثر في عالم الأنمي:\r\n\r\n### **أنواع الأنمي**\r\n1. **شونن (Shonen)**: يستهدف الشباب الذكور ويتميز بالحركة والمغامرات. أمثلة مشهورة تشمل \"ناروتو\" و\"ون بيس\".\r\n2. **شوجو (Shojo)**: يستهدف الفتيات ويتميز بالرومانسية والدراما. أمثلة مشهورة تشمل \"فروتس باسكت\" و\"سوريدمو سيكاي وا أوتسوكوشي\".\r\n3. **سينين (Seinen)**: يستهدف البالغين الذكور ويتميز بالقصص المعقدة والمحتوى الأكثر نضجًا. أمثلة مشهورة تشمل \"بيرسيرك\" و\"غوست إن ذا شيل\".\r\n4. **جوسي (Josei)**: يستهدف البالغات ويتميز بالقصص الرومانسية والدرامية. أمثلة مشهورة تشمل \"نودامي كانتابيلي\" و\"بارادايس كيس\".\r\n5. **ميكا (Mecha)**: يركز على الروبوتات العملاقة والمعارك الفضائية. أمثلة مشهورة تشمل \"غاندام\" و\"إيفانجيليون\".\r\n\r\n### **عناصر القصة**\r\n- **البطل**: غالبًا ما يكون هناك بطل رئيسي يواجه تحديات كبيرة وينمو ويتطور على مدار القصة.\r\n- **الخصم**: الشخصيات الشريرة أو التحديات التي يجب على البطل التغلب عليها.\r\n- **العالم**: العالم الذي تدور فيه الأحداث، سواء كان خياليًا أو مستقبليًا أو مستوحى من الواقع.\r\n- **الموضوعات**: تشمل الصداقة، الشجاعة، الحب، التضحية، والعدالة.\r\n\r\n### **الإنتاج**\r\n- **الاستوديوهات**: هناك العديد من الاستوديوهات الشهيرة التي تنتج الأنمي، مثل \"ستوديو غيبلي\"، \"مادهاوس\"، و\"كيوتو أنيميشن\".\r\n- **المخرجون**: بعض المخرجين أصبحوا أيقونات في عالم الأنمي، مثل هاياو ميازاكي وماكوتو شينكاي.\r\n\r\n### **التأثير الثقافي**\r\n- **العالمية**: الأنمي أصبح له جمهور عالمي كبير، ويُترجم إلى العديد من اللغات.\r\n- **المهرجانات**: هناك مهرجانات ومعارض مخصصة للأنمي، مثل \"كوميك كون\" و\"أنمي إكسبو\".\r\n- **التأثير على الفنون الأخرى**: الأنمي أثر على العديد من الفنون الأخرى، بما في ذلك الأفلام، الألعاب، والأزياء.', NULL, NULL, 'إشتراكات أنمي', '1729868096-8ecfac5a-8574-4255-ba92-4d54851b536e-1000x571.42857142857-ey0U1K2uVjRL1yUW7KD1Si3m7Yw1gKQ5k7NRvuI0.jpg', 1, '2024-07-21 01:03:24', '2025-11-14 23:29:01'),
(51, 28, 'كتب التجارة الألكترونية - wolf station', 'يوفر Wolf Station كتب التجارة الإلكترونية للمهتمين بإنشاء بيزنس خاص بهم أونلاين، بأسعار رمزية وفي متناول الجميع لمساعدتهم على البدء والنجاح و التقدم .', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'كتب التجارة الألكترونية', 'مكتبة الكتب الإلكترونية هي منصة رقمية تتيح لك الوصول إلى مجموعة واسعة من الكتب في مختلف المجالات. يمكنك من خلالها تحميل وقراءة الكتب بسهولة على جهازك الإلكتروني، سواء كان هاتفًا ذكيًا أو جهازًا لوحيًا أو حاسوبًا. \r\n\r\nتتميز هذه المكتبات بتوفيرها لمجموعة متنوعة من الكتب، بما في ذلك الروايات، الكتب التاريخية، الكتب العلمية، كتب التنمية الذاتية، والعديد من الأنواع الأخرى. بعض المكتبات الإلكترونية الشهيرة تشمل:\r\n\r\n1. **مكتبة نور**: تحتوي على آلاف الكتب العربية في مختلف المجالات، وتتيح للمستخدمين تحميل الكتب وقراءتها مجانًا¹.\r\n2. **أبجد**: توفر مكتبة أبجد آلاف الكتب والروايات العربية والعالمية المترجمة، ويمكنك تحميل الكتب وقراءتها دون الحاجة إلى الإنترنت².\r\n3. **كتبنا**: مكتبة إلكترونية تحتوي على مجموعة كبيرة من الكتب العربية المجانية في مجالات متنوعة مثل علم النفس، وتطوير الذات، والدين، والتاريخ³.\r\nبالطبع! إليك المزيد من المكتبات الإلكترونية التي قد تهمك:\r\n\r\n4. **مكتبة جوجل بلاي**: تحتوي على مجموعة ضخمة من الكتب الإلكترونية في مختلف المجالات واللغات، بما في ذلك الكتب العربية. يمكنك شراء الكتب أو تحميل بعضها مجانًا.\r\n5. **أمازون كيندل**: توفر مكتبة كيندل مجموعة واسعة من الكتب الإلكترونية، بما في ذلك الكتب العربية. يمكنك قراءة الكتب على أجهزة كيندل أو عبر تطبيق كيندل على الهواتف الذكية والأجهزة اللوحية.\r\n6. **مشروع جوتنبرج**: يحتوي على آلاف الكتب الإلكترونية المجانية في المجال العام، بما في ذلك بعض الكتب العربية الكلاسيكية.', NULL, NULL, 'كتب التجارة الألكترونية', '1729866574-Screenshot 2024-10-25 172530.png', 1, '2024-07-21 23:16:02', '2025-11-11 17:31:07'),
(53, 31, 'اشتراكات chat gpt 4 plus', 'يوفر wolf statio اشتراكات chat gpt الذي يعد طفره في العالم الحديث الذي يساعد في الدراسه و العمل و البرمجه بأسعار اقل من الاصليه ب 70%', 'Keyword Text chatgpd chat gptt chat gpti chat gprt wchat gpt chat gp3t chat gpt Ã§hat gpt chatgpt 4 gpt chat gpt chats gopt chat gpt chat3 gtp char chatgpt app chaat openai chat gpt free open ai chat gtp openai chatgtp open ai chatgp opan ai chat gpt open ai chat cpt openai chatgpd artificial intelligence chat gpt openai chat chatgpt openai chatgpt free online chatgpt web chat gtp open ai chat gdp open ai chap gpt openai chat cpt openai chat gdp openai chat gpt openi chat pgt openai chatgp openai chat ai gpt openchar ai chat gpt ai open ai chat gpt open aichat gpt chat gpt open ai chat gpt 3.5 open ai chats open chat gpt chat gpt 4.0 www chatgpt open ai chatgpt openai chat gpt chat openia chat gpt chat log in chat gpt free version chat openai gpt chat open gtp newchat gpt free chat gbt chat gpt mean chat gbt ai online chat gpt gptchatbot chatgpt drawing chatgpt training www chat gpt com gtpchat chat gpt company gpt ia chat chat gpt for free chat gpt coding gptbot chat gpt app download gpt chat online chat gpt examples website chat gpt open ai chatgpt app chatgpt app android free gpt chat chat gpt team hcat gpt chat gpt app android google gpt chat gpt4 chat open source chatgpt chatgpt opensource opensource chatgpt chat gpt for android chat gpt app free chat gpt download free chat gtp4 chat gbt online chat openai com app chat gbt app free chatgpt app openai chat gpt app chatgpt 3.0 chatgpt official app chatgpt full form chatgpt com chat chat gpt free app official chatgpt app chatgpt free to use openai com chatgpt chat gpt article chat gpt papers echatgpt openai gpt chat chat gpt open source i chat gpt chat gpt official website about chatgpt chat gtp com coding chat gpt chat gpt release chat gpt ios open ai gpt chat chat gpt generative ai chat openai com gpt open source chat gpt chat gpt for art aichat openai chat gpt new version chat gpt beta https openai com chatgpt chat gpt free to use chat gpt without signing up chat with gpt3 open ai chat gpt app chat gpt openai app chat gpt english gpt openai chat talk with chat gpt sign up chatgpt gpt chat open ai gpt chat com https open ai chat chat gpt c chat gpt home assistant chat gpt language chat gpt s chat gpt3 free gpt 3 ai chat chatgptbot chat gpt ai tool chat gpt on android chat openai download the chat gpt openai chatgpt android chat gpt openai com openai new chat accessing chat gpt chat gpt without sign in chat gpt app windows chat gpt sign chat gpt open al gpt chat website chat gbt download online gpt chat chat com gpt chat gpt pc chat gpt is free gpt chat web ai chat gpt 3 chat gpt 3 openai chat gpt open ai com ai chat gpt3 chat gbt openai chat gpt3 openai openai gpt 3 chat chat gpt open ai app open ai chat gpt3 open ai chat gpt 3 website for chat gpt google chat gpt ai chat gpt ai online openai com chat gpt chat gbt pro openai chat gpt 3 openai chat gpt3 ai open chat gpt chat gpt chan meaning of chat gpt open ai gpt 3 chat openai gpt3 chat original chat gpt app chat open ai chat chat gpt content writing chat gpt 3.5 app chat openai gpt chat chatgpt by open ai openai chatgpt sign up chat online gpt chatgpt from openai chat gpt ai open chat gbt chat chat gpt 3 open ai chat gpt au chat gpt g chat gpt old version chat gpt open au chat gpt open chat chat gpt3 open ai google and chat gpt gpt in chat gpt use of chat gpt using chat gpt for coding chat gpt 3 download chat gpt com chat download gpt chat chatgpt com download chatgpt 3 download chat gpt ai website chatgpt openai download chat open ai chat gpt chat gpt by openai chat openai chat gpt open ai talk chat gpt 2022 chat gpt 4 beta chat gpt coding examples chat gpt homepage chat gpt out chat gtp openai chatgpt chat openai com chatgpt open ai chat gptai chat http chat gpt https open ai chat gpt https openai com chat gpt official chat gpt website open ai and chat gpt open at chat gpt open chat openai openai chatgpt 3 openat chatgpt programming with chat gpt chat with gpt 3 ai open all chat gpt gbt3 chat chat openai chat app www openai com chat gpt chat gpt app android download chat gpt open all chat gpt real app chat gpt free download for android chat gpt how to download chat with open ai chat gpt from openai openai chat gpt app download web gpt chat chat gpt full version chat gpt openai download openai chat gpt download talk to gpt 3 ai chatgpt 3 app open gpt ai chat chatgpt download openai chat gpt type ai chat gpt in english open ai chat gpt download chap openai chat cgat openai cha gpt openai char gpt openai chart gpt openai chat chart openai com chat chat ai open gpt chat chatgpt com chat comgpt chat gbt beta chat gbt use chat got gpt chat gp3 ai chat gpt 3 chat chat gpt 3 examples chat gpt 3 how to use chat gpt 3 open source chat gpt and coding chat gpt app openai chat gpt chat openai chat gpt de open ai chat gpt from open ai chat gpt in android chat gpt open ai chat chat gpt open eye chat gpt openai android chat gpt openai chat chat gpt3 demo chat gptbot chat gtp3 openai chat open ai deutsch chat openai gpt 3 chat openai gpt com chat openai gpt3 chatgpt 3 openai chatgpt chat openai chatgpt3 openai cht openai cht openai com download chat gpt 3 google assistant chat gpt google on chat gpt gpt 3 chat openai gpt3 chat ai gpt3 chat openai gpt3 openai chat gtp chat openai open ai chat gp3 open ai chat gpt sign up open ai chat gtp3 open ai chatgpt 3 open ai com chat gpt open ai gpt3 chat open chat ai chat gpt open chat gpt3 open i chat gpt openai ai chat gpt openai char gpt openai chat cpt openai chat gp3 openai chat gpt sign up openai chat gtp3 openai chat pgt openai chat pt openai\'s new chatgpt openchat gpt3 talk to openai gpt 3 you com chat gpt', 'اشتراكات chat gpt 4 plus', 'ChatGPT هو نموذج ذكاء صناعي يستخدم التعلم العميق لإنشاء نص يشبه الإنسان استنادًا إلى الاستفسارات من المستخدمين مثلك. يعمل عن طريق التنبؤ بالكلمة التالية في النص المعطى، استنادًا إلى الأنماط التي تعلمها من كمية ضخمة من البيانات أثناء عملية التدريب. يحدث السحر أثناء عملية التدريب. ¹²', NULL, NULL, 'اشتراكات chat gpt 4 plus', '1729867520-5701518a-bc92-4dc6-b0bf-db6bb3ee0ca6-1000x562.webp', 1, '2024-07-26 05:17:26', '2025-11-04 07:19:30'),
(105, 58, 'بوسترات لعيبة | أفضل بوسترات لاعبي كرة القدم لعشاق الكرة', 'تسوق بوسترات لعيبة كرة القدم بتصميمات مميزة وجودة طباعة عالية لعشاق الكرة. بوسترات رياضية مناسبة للغرف والمكاتب والهدايا بمظهر جذاب وعصري.تسوق بوسترات لعيبة كرة القد', 'بوسترات لعيبة, بوسترات لاعبين, بوسترات كرة قدم, بوسترات رياضية, صور لاعبي كرة القدم, بوسترات فيفا, posters football players', 'بوسترات لعيبة', 'مجموعة بوسترات لعيبة كرة القدم بتصميمات رياضية مميزة وجودة طباعة عالية تناسب عشاق الكرة. \r\nاختيارات متنوعة لأشهر اللاعبين تناسب الغرف، المكاتب، وزوايا الجيمنج.\r\n\r\n✅ تصميمات متنوعة للاعبين مشهورين\r\n✅ جودة طباعة ممتازة وألوان واضحة\r\n✅ مناسبة للديكور والهدايا\r\n✅ طابع رياضي أنيق لعشاق كرة القدم\r\n\r\nاختر البوستر المناسب لك وابدأ في تجهيز مكانك بلمسة كروية مميزة.', NULL, NULL, 'بوسترات-لعيبة', '1771970268-بوسترات-لعيبة.webp', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bannars`
--

DROP TABLE IF EXISTS `bannars`;
CREATE TABLE `bannars` (
  `Bannar_id` bigint(20) UNSIGNED NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `describe` text DEFAULT NULL,
  `updated` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bannars`
--

INSERT INTO `bannars` (`Bannar_id`, `link`, `describe`, `updated`, `img`, `is_active`, `created_at`, `updated_at`) VALUES
(16, 'https://wolfstation-store.com/', NULL, NULL, '1771983098.png', 1, '2026-02-25 03:31:38', '2026-02-25 03:31:38');

-- --------------------------------------------------------

--
-- Table structure for table `blogseos`
--

DROP TABLE IF EXISTS `blogseos`;
CREATE TABLE `blogseos` (
  `blogseo_id` bigint(20) UNSIGNED NOT NULL,
  `tayeb` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `describe` text DEFAULT NULL,
  `kyword` longtext DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `text` longtext DEFAULT NULL,
  `cost` varchar(255) DEFAULT NULL,
  `le` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `shoo` varchar(255) DEFAULT NULL,
  `instok` varchar(255) DEFAULT NULL,
  `updated` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
CREATE TABLE `brands` (
  `brand_id` bigint(20) UNSIGNED NOT NULL,
  `cat_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `describe` text DEFAULT NULL,
  `kyword` longtext DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `text` longtext DEFAULT NULL,
  `cost` varchar(255) DEFAULT NULL,
  `le` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `shoo` varchar(255) DEFAULT NULL,
  `instok` varchar(255) DEFAULT NULL,
  `updated` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
CREATE TABLE `carts` (
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `post_id` bigint(20) UNSIGNED DEFAULT NULL,
  `post_con_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cost` varchar(255) DEFAULT NULL,
  `add` int(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `options_json` longtext DEFAULT NULL,
  `options_hash` varchar(64) DEFAULT NULL,
  `options_extra` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`cart_id`, `user_id`, `session_id`, `post_id`, `post_con_id`, `cost`, `add`, `created_at`, `updated_at`, `options_json`, `options_hash`, `options_extra`) VALUES
(441, 150, NULL, 255, NULL, NULL, 1, '2025-12-23 10:11:07', '2025-12-23 10:11:07', NULL, NULL, 0.00),
(442, 150, NULL, 246, NULL, NULL, 1, '2025-12-23 10:11:12', '2025-12-23 10:11:12', NULL, NULL, 0.00),
(443, 150, NULL, 249, NULL, NULL, 1, '2025-12-23 10:11:16', '2025-12-23 10:11:16', NULL, NULL, 0.00),
(444, 150, NULL, 243, NULL, NULL, 1, '2025-12-23 10:11:20', '2025-12-23 10:11:20', NULL, NULL, 0.00),
(446, 150, NULL, 245, NULL, NULL, 1, '2025-12-31 12:49:29', '2025-12-31 12:49:29', NULL, NULL, 0.00),
(447, 150, NULL, 258, NULL, NULL, 1, '2026-01-11 10:29:10', '2026-01-11 10:29:10', NULL, NULL, 0.00),
(448, 150, NULL, 257, NULL, NULL, 1, '2026-01-11 11:16:57', '2026-01-11 11:16:57', NULL, NULL, 0.00),
(449, 150, NULL, 244, NULL, NULL, 1, '2026-01-25 15:12:50', '2026-01-25 15:12:50', NULL, NULL, 0.00),
(450, 150, NULL, 241, NULL, NULL, 1, '2026-01-31 18:35:29', '2026-01-31 18:35:29', NULL, NULL, 0.00),
(475, NULL, 'zX9Cx66wSc90WEypgSetOsVsQAr156Nzv3UZdqhY', 243, NULL, NULL, 1, '2026-02-14 17:23:49', '2026-02-14 17:23:49', NULL, NULL, 0.00),
(476, NULL, 'zX9Cx66wSc90WEypgSetOsVsQAr156Nzv3UZdqhY', 245, NULL, NULL, 1, '2026-02-14 17:34:04', '2026-02-14 17:34:04', NULL, NULL, 0.00),
(477, NULL, 'zX9Cx66wSc90WEypgSetOsVsQAr156Nzv3UZdqhY', 245, NULL, NULL, 1, '2026-02-14 17:34:05', '2026-02-14 17:34:05', NULL, NULL, 0.00),
(478, NULL, 'zX9Cx66wSc90WEypgSetOsVsQAr156Nzv3UZdqhY', 245, NULL, NULL, 1, '2026-02-14 17:34:10', '2026-02-14 17:34:10', NULL, NULL, 0.00),
(479, NULL, 'zX9Cx66wSc90WEypgSetOsVsQAr156Nzv3UZdqhY', 245, NULL, NULL, 1, '2026-02-14 17:34:11', '2026-02-14 17:34:11', NULL, NULL, 0.00),
(480, NULL, 'zX9Cx66wSc90WEypgSetOsVsQAr156Nzv3UZdqhY', 245, NULL, NULL, 1, '2026-02-14 17:34:18', '2026-02-14 17:34:18', NULL, NULL, 0.00),
(481, NULL, 'zX9Cx66wSc90WEypgSetOsVsQAr156Nzv3UZdqhY', 243, NULL, NULL, 1, '2026-02-14 17:34:18', '2026-02-14 17:34:18', NULL, NULL, 0.00),
(482, NULL, 'zX9Cx66wSc90WEypgSetOsVsQAr156Nzv3UZdqhY', 243, NULL, NULL, 1, '2026-02-14 17:34:24', '2026-02-14 17:34:24', NULL, NULL, 0.00),
(483, NULL, 'zX9Cx66wSc90WEypgSetOsVsQAr156Nzv3UZdqhY', 246, NULL, NULL, 1, '2026-02-14 17:34:25', '2026-02-14 17:34:25', NULL, NULL, 0.00),
(484, NULL, 'zX9Cx66wSc90WEypgSetOsVsQAr156Nzv3UZdqhY', 246, NULL, NULL, 1, '2026-02-14 17:34:31', '2026-02-14 17:34:31', NULL, NULL, 0.00),
(485, NULL, 'zX9Cx66wSc90WEypgSetOsVsQAr156Nzv3UZdqhY', 246, NULL, NULL, 1, '2026-02-14 17:34:32', '2026-02-14 17:34:32', NULL, NULL, 0.00),
(486, NULL, 'zX9Cx66wSc90WEypgSetOsVsQAr156Nzv3UZdqhY', 246, NULL, NULL, 1, '2026-02-14 17:34:33', '2026-02-14 17:34:33', NULL, NULL, 0.00),
(487, NULL, 'zX9Cx66wSc90WEypgSetOsVsQAr156Nzv3UZdqhY', 246, NULL, NULL, 1, '2026-02-14 17:34:38', '2026-02-14 17:34:38', NULL, NULL, 0.00),
(594, NULL, 'dea1MKsMR9PljYdwIv84wWkLXD4J5PLzFVWdY29W', 257, NULL, NULL, 1, '2026-02-24 14:26:24', '2026-02-24 14:26:24', NULL, NULL, 0.00),
(595, NULL, 'dea1MKsMR9PljYdwIv84wWkLXD4J5PLzFVWdY29W', 258, NULL, NULL, 1, '2026-02-24 14:26:55', '2026-02-24 14:26:55', NULL, NULL, 0.00),
(596, NULL, 'dea1MKsMR9PljYdwIv84wWkLXD4J5PLzFVWdY29W', 257, NULL, NULL, 1, '2026-02-24 14:26:58', '2026-02-24 14:26:58', NULL, NULL, 0.00),
(597, NULL, 'dea1MKsMR9PljYdwIv84wWkLXD4J5PLzFVWdY29W', 241, NULL, NULL, 1, '2026-02-24 14:27:10', '2026-02-24 14:27:10', NULL, NULL, 0.00),
(598, NULL, 'dea1MKsMR9PljYdwIv84wWkLXD4J5PLzFVWdY29W', 242, NULL, NULL, 1, '2026-02-24 14:27:50', '2026-02-24 14:27:50', NULL, NULL, 0.00),
(599, NULL, 'dea1MKsMR9PljYdwIv84wWkLXD4J5PLzFVWdY29W', 245, NULL, NULL, 1, '2026-02-24 14:37:13', '2026-02-24 14:37:13', NULL, NULL, 0.00),
(600, NULL, 'dea1MKsMR9PljYdwIv84wWkLXD4J5PLzFVWdY29W', 246, NULL, NULL, 1, '2026-02-24 14:37:15', '2026-02-24 14:37:15', NULL, NULL, 0.00),
(601, NULL, '4m7iJIQ9ThDHlmg9RfAq6EmRcQbfGmP0S18gMOmG', 254, NULL, NULL, 1, '2026-02-24 21:26:39', '2026-02-24 21:26:39', NULL, NULL, 0.00),
(603, 152, NULL, 506, NULL, NULL, 1, '2026-02-24 23:39:07', '2026-02-25 00:17:09', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0627\\u0644\\u0645\\u0634\\u063a\\u0644\":{\"name\":\"\\u0628\\u0648\\u0633\\u062a\\u0631 \\u0632\\u062c\\u0627\\u062c\\u064a\",\"price\":0,\"type\":\"paid\"}}', 'ca60d198be77cef253e30bbbabaf6a4083d59603278a020a88b68c8c6640af6f', 0.00),
(604, 152, NULL, 507, NULL, NULL, 1, '2026-02-25 00:40:43', '2026-02-25 01:10:50', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0627\\u0644\\u0641\\u0631\\u064a\\u0645\":\"\\u0641\\u0631\\u064a\\u0645 \\u062e\\u0634\\u0628\\u064a\"}', '18cfcb8f57f5c6c8d2a230cdb8ba35834cc78943df10858b1d2d114ea1ba9534', 0.00),
(605, 152, NULL, 507, NULL, NULL, 1, '2026-02-25 00:40:51', '2026-02-25 00:40:51', NULL, NULL, 0.00),
(606, 152, NULL, 507, NULL, NULL, 1, '2026-02-25 00:40:54', '2026-02-25 00:40:54', NULL, NULL, 0.00),
(607, 152, NULL, 507, NULL, NULL, 1, '2026-02-25 00:40:55', '2026-02-25 00:40:55', NULL, NULL, 0.00),
(608, 152, NULL, 507, NULL, NULL, 1, '2026-02-25 00:40:55', '2026-02-25 00:40:55', NULL, NULL, 0.00),
(609, 152, NULL, 507, NULL, NULL, 1, '2026-02-25 00:40:55', '2026-02-25 00:40:55', NULL, NULL, 0.00),
(610, 152, NULL, 507, NULL, NULL, 1, '2026-02-25 00:40:56', '2026-02-25 00:40:56', NULL, NULL, 0.00),
(611, 152, NULL, 507, NULL, NULL, 1, '2026-02-25 00:40:56', '2026-02-25 00:40:56', NULL, NULL, 0.00),
(612, 152, NULL, 507, NULL, NULL, 1, '2026-02-25 00:40:56', '2026-02-25 00:40:56', NULL, NULL, 0.00),
(615, 154, NULL, 507, NULL, NULL, 3, '2026-02-25 08:20:44', '2026-02-25 20:34:05', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0627\\u0644\\u0645\\u0642\\u0627\\u0633\":{\"name\":\"15 \\u00d7 20 \\u0633\\u0645\",\"price\":20,\"type\":\"paid\"}}', '34adad1f2d8c70d66cf9fa2118482f1f4d5f5aa88f96b6b7ab5ab7aeb05224a8', 40.00),
(616, 154, NULL, 507, NULL, NULL, 1, '2026-02-25 08:20:45', '2026-02-25 20:34:02', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0627\\u0644\\u0645\\u0642\\u0627\\u0633\":{\"name\":\"15 \\u00d7 20 \\u0633\\u0645\",\"price\":10,\"type\":\"paid\"}}', '002bc45e5964c7cdd41eca77f365388c4003f5a1a4e4a963391c2fa917da6b2f', 50.00),
(617, 154, NULL, 507, NULL, NULL, 1, '2026-02-25 08:20:48', '2026-02-25 20:34:00', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0627\\u0644\\u0641\\u0631\\u064a\\u0645\":\"\\u0641\\u0631\\u064a\\u0645 \\u062e\\u0634\\u0628\\u064a\",\"\\u0627\\u062e\\u062a\\u0631 \\u0627\\u0644\\u0645\\u0642\\u0627\\u0633\":{\"name\":\"15 \\u00d7 20 \\u0633\\u0645\",\"price\":10,\"type\":\"paid\"}}', 'd766779156e1c7ca56bba0b9ef9cefd392d1868b1ef2bf2c29928163cee499a6', 50.00),
(618, 154, NULL, 507, NULL, NULL, 1, '2026-02-25 08:20:49', '2026-02-25 20:33:56', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0627\\u0644\\u0641\\u0631\\u064a\\u0645\":[\"\\u0641\\u0631\\u064a\\u0645 \\u062e\\u0634\\u0628\\u064a\",\"\\u0641\\u0631\\u064a\\u0645 \\u0645\\u0639\\u062f\\u0646\\u064a\"],\"\\u0627\\u062e\\u062a\\u0631 \\u0627\\u0644\\u0645\\u0642\\u0627\\u0633\":[{\"name\":\"15 \\u00d7 20 \\u0633\\u0645\",\"price\":10,\"type\":\"paid\"},{\"name\":\"15 \\u00d7 20 \\u0633\\u0645\",\"price\":20,\"type\":\"paid\"}]}', '22ac6d24604d551de6dd85571af84e5ea6ed3f591a0d9160e1af1f655efc3186', 40.00),
(619, 154, NULL, 507, NULL, NULL, 1, '2026-02-25 08:20:49', '2026-02-25 20:33:51', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0627\\u0644\\u0641\\u0631\\u064a\\u0645\":[\"\\u0641\\u0631\\u064a\\u0645 \\u062e\\u0634\\u0628\\u064a\",\"\\u0641\\u0631\\u064a\\u0645 \\u0628\\u0644\\u0627\\u0633\\u062a\\u064a\\u0643\\u064a\"],\"\\u0627\\u062e\\u062a\\u0631 \\u0627\\u0644\\u0645\\u0642\\u0627\\u0633\":[{\"name\":\"15 \\u00d7 20 \\u0633\\u0645\",\"price\":10,\"type\":\"paid\"},{\"name\":\"30 \\u00d7 40 \\u0633\\u0645\",\"price\":40,\"type\":\"paid\"}]}', '6ad29dad8c17fea3b12f8255c1fc45f8474db55d8dd75129e1cff62139df2320', 100.00),
(626, 151, NULL, 506, NULL, NULL, 1, '2026-02-25 17:22:15', '2026-02-26 00:52:22', '[]', NULL, 0.00),
(627, 154, NULL, 506, NULL, NULL, 2, '2026-02-25 20:33:16', '2026-02-25 20:33:32', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0627\\u0644\\u0645\\u0634\\u063a\\u0644\":[{\"name\":\"\\u0628\\u0648\\u0633\\u062a\\u0631 \\u0632\\u062c\\u0627\\u062c\\u064a\",\"price\":0,\"type\":\"paid\"},{\"name\":\"\\u0628\\u0648\\u0633\\u062a\\u0631 \\u062e\\u0634\\u0628\\u064a\",\"price\":0,\"type\":\"paid\"},{\"name\":\"\\u0628\\u0648\\u0633\\u062a\\u0631 \\u0641\\u064a\\u0646\\u064a\\u0644\",\"price\":0,\"type\":\"paid\"}]}', '98b17675f6270073ee9ba6da2cf6d813e13dfb8efdeb3978bdff11f0e9247a27', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `cart_cons`
--

DROP TABLE IF EXISTS `cart_cons`;
CREATE TABLE `cart_cons` (
  `cart_con_id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(200) NOT NULL,
  `text` varchar(255) DEFAULT NULL,
  `selectoption` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart_cons`
--

INSERT INTO `cart_cons` (`cart_con_id`, `cart_id`, `user_id`, `text`, `selectoption`, `created_at`, `updated_at`) VALUES
(569, 399, '5', NULL, NULL, '2025-07-15 21:05:15', '2025-07-15 21:05:15'),
(570, 400, '5', NULL, NULL, '2025-07-15 21:07:26', '2025-07-15 21:07:26'),
(571, 404, '86', '8', NULL, '2025-07-20 02:21:21', '2025-07-20 02:21:21'),
(572, 404, '86', 'admin@admin.com', NULL, '2025-07-20 02:21:21', '2025-07-20 02:21:21'),
(573, 404, '86', '123456789', NULL, '2025-07-20 02:21:21', '2025-07-20 02:21:21'),
(574, 404, '86', NULL, NULL, '2025-07-20 02:21:21', '2025-07-20 02:21:21'),
(575, 405, '0', 'hh', NULL, '2025-07-20 23:38:39', '2025-07-20 23:38:39'),
(576, 405, '0', 'mohamed@gamil.com', NULL, '2025-07-20 23:38:39', '2025-07-20 23:38:39'),
(577, 405, '0', '123456789', NULL, '2025-07-20 23:38:39', '2025-07-20 23:38:39'),
(578, 405, '0', NULL, NULL, '2025-07-20 23:38:39', '2025-07-20 23:38:39'),
(579, 406, '5', 'kk', 'ziad', '2025-07-20 23:39:57', '2025-07-20 23:39:57'),
(580, 406, '5', 'mohamed@gamil.com', 'ziad', '2025-07-20 23:39:57', '2025-07-20 23:39:57'),
(581, 406, '5', '123456789', 'ziad', '2025-07-20 23:39:57', '2025-07-20 23:39:57'),
(582, 406, '5', NULL, 'ziad', '2025-07-20 23:39:57', '2025-07-20 23:39:57'),
(583, 407, '5', 'hh', 'ziad', '2025-07-22 23:15:48', '2025-07-22 23:15:48'),
(584, 407, '5', 'mohamed@gamil.com', 'ziad', '2025-07-22 23:15:48', '2025-07-22 23:15:48'),
(585, 407, '5', '123456789', 'ziad', '2025-07-22 23:15:48', '2025-07-22 23:15:48'),
(586, 407, '5', NULL, 'ziad', '2025-07-22 23:15:48', '2025-07-22 23:15:48'),
(587, 411, '5', NULL, NULL, '2025-07-30 23:11:35', '2025-07-30 23:11:35'),
(588, 412, '5', NULL, NULL, '2025-07-30 23:12:13', '2025-07-30 23:12:13');

-- --------------------------------------------------------

--
-- Table structure for table `cats`
--

DROP TABLE IF EXISTS `cats`;
CREATE TABLE `cats` (
  `cat_id` bigint(20) NOT NULL,
  `home_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `describe` text DEFAULT NULL,
  `kyword` longtext DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `text` longtext DEFAULT NULL,
  `cost` varchar(255) DEFAULT NULL,
  `le` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `updated` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cats`
--

INSERT INTO `cats` (`cat_id`, `home_id`, `title`, `describe`, `kyword`, `name`, `text`, `cost`, `le`, `url`, `img`, `is_active`, `updated`, `created_at`, `updated_at`) VALUES
(25, 1, 'اشتراكات iptv بجوده عالية -wolf station', 'يتوفر لدى wolf station اشتراكات iptv بدون تقطيع وبجوده عاليه,مع دعم فني على مدار اليوم, و (ضمان ذهبي) , ويتضمن الاشتراك افلام و مسلسلات و جميع البطولات العالمية', 'iptv iptv smarters pro iptv smarters iptv smarter pro best iptv iptv box iptv subscription iptv stream smart iptv iptv service iptv providers iptv github best iptv for firestick 2022 ip tv box xtream iptv smarters iptv best iptv service flix iptv buy iptv iptv m3u github iptv free iptv iptv 4k formuler z11 pro max premium iptv', 'أشتراكات iptv', 'اشتراكات IPTV (تلفزيون بروتوكول الإنترنت) هي خدمات تتيح لك مشاهدة القنوات التلفزيونية والمحتوى عبر الإنترنت بدلاً من استخدام الكابلات التقليدية أو الأقمار الصناعية. إليك بعض النقاط الرئيسية حول اشتراكات IPTV:\r\n\r\n1. **التنوع في المحتوى**: توفر اشتراكات IPTV مجموعة واسعة من القنوات التلفزيونية، بما في ذلك القنوات الرياضية، الإخبارية، الترفيهية، والأفلام. يمكن أن تشمل أيضًا محتوى عند الطلب (VOD) مثل الأفلام والمسلسلات¹.\r\n\r\n2. **الجودة العالية**: تقدم العديد من خدمات IPTV جودة بث عالية تصل إلى 4K، مما يوفر تجربة مشاهدة ممتازة للمستخدمين².\r\n\r\n3. **المرونة**: يمكنك مشاهدة المحتوى على مجموعة متنوعة من الأجهزة مثل التلفزيونات الذكية، الهواتف الذكية، الأجهزة اللوحية، وأجهزة الكمبيوتر. بعض الخدمات تدعم أيضًا أجهزة مثل Amazon Fire Stick وIPTV Box¹.\r\n\r\n4. **التكلفة**: تختلف تكلفة اشتراكات IPTV بناءً على الخدمة والمزايا المقدمة. هناك خدمات مجانية وأخرى مدفوعة تقدم ميزات إضافية مثل جودة بث أعلى وخيارات محتوى أوسع².\r\n\r\n5. **التجربة المجانية**: تقدم بعض خدمات IPTV فترات تجربة مجانية للمستخدمين لتجربة الخدمة قبل الالتزام بالاشتراك المدفوع².', NULL, NULL, 'أشتراكات iptv', '1728920571-اشتراكات-iptv.png', 1, '1766061224', '2024-07-16 23:16:40', '2025-10-05 19:15:44'),
(26, 1, 'افضل إشتراكات أنمي بجوده عالية وضمان ذهبي  - wolf station', 'يوفر wolf station اشتراكات لعرض الانمي وبجوده 4k مع تحديث للحلقات و الافلام بكل دوري ويضم احدث ما وصل اليه الانمي الياباني و مسلسلات نيتفلكس وغيره بأشتراك واحد فقط', 'انمي anime x add anime 4up anime add anime com akibanime_store anemi 18 anime * 6 anime 20 anime 2001 com anime 2m anime 4 ever anime 4 up anime 4u anime ahiru anime arabic anime arabic apk anime atchi anime ate anime black apk anime bleach 1 anime blkom anime cloud com anime dragon ball super download anime for appanime dragon ball super super hero one piece my hero academia naruto shippuden dragon ball z bleach naruto chainsaw man anime akira hidive one punch man jujutsu kaisen movie boruto fruits basket one piece film red dragon ball super hero anime merch one piece merch dragon ball super super hero full movie sailor moon anime shirts one piece vans watch anime haikyuu', 'أشتراكات أنمي', 'الأنمي هو نوع من الرسوم المتحركة اليابانية التي تتميز بأسلوبها الفني الفريد وقصصها المتنوعة. يمكن أن تتراوح موضوعات الأنمي من المغامرات والخيال العلمي إلى الرومانسية والدراما. إليك بعض العناصر الأساسية التي تميز الأنمي:\r\n\r\n1. **الرسوم المتحركة**: يتميز الأنمي بأسلوب فني مميز يشمل تصميم الشخصيات، الخلفيات، والألوان الزاهية. الرسوم المتحركة يمكن أن تكون ثنائية الأبعاد أو ثلاثية الأبعاد.\r\n\r\n2. **القصة**: تتنوع قصص الأنمي بشكل كبير. يمكن أن تكون مستوحاة من المانغا (القصص المصورة اليابانية)، الروايات، الألعاب، أو تكون قصص أصلية. القصص غالبًا ما تكون معقدة وتحتوي على تطورات درامية وشخصيات متعددة الأبعاد.\r\n\r\n3. **الشخصيات**: الشخصيات في الأنمي غالبًا ما تكون مميزة ولها تصميمات فريدة. يمكن أن تكون الشخصيات بشرية أو غير بشرية، وغالبًا ما تكون لها خلفيات وقصص شخصية معقدة.\r\n\r\n4. **الموسيقى**: الموسيقى تلعب دورًا كبيرًا في الأنمي، سواء كانت موسيقى تصويرية أو أغاني افتتاحية وختامية. الموسيقى تساعد في تعزيز الجو العام للقصة وتقديم الشخصيات.\r\n\r\n5. **الثقافة**: الأنمي يعكس الكثير من جوانب الثقافة اليابانية، سواء من خلال اللغة، العادات، أو الأماكن. يمكن أن يقدم الأنمي نظرة عميقة على المجتمع الياباني وتقاليده.\r\n\r\n6. **التنوع**: هناك أنواع عديدة من الأنمي، مثل الشونن (للشباب)، الشوجو (للفتيات)، السينين (للبالغين)، والميكا (الروبوتات). كل نوع يستهدف جمهورًا معينًا وله أسلوبه وموضوعاته الخاصة.\r\n\r\nبالطبع! دعنا نتعمق أكثر في عالم الأنمي:\r\n\r\n### **أنواع الأنمي**\r\n1. **شونن (Shonen)**: يستهدف الشباب الذكور ويتميز بالحركة والمغامرات. أمثلة مشهورة تشمل \"ناروتو\" و\"ون بيس\".\r\n2. **شوجو (Shojo)**: يستهدف الفتيات ويتميز بالرومانسية والدراما. أمثلة مشهورة تشمل \"فروتس باسكت\" و\"سوريدمو سيكاي وا أوتسوكوشي\".\r\n3. **سينين (Seinen)**: يستهدف البالغين الذكور ويتميز بالقصص المعقدة والمحتوى الأكثر نضجًا. أمثلة مشهورة تشمل \"بيرسيرك\" و\"غوست إن ذا شيل\".\r\n4. **جوسي (Josei)**: يستهدف البالغات ويتميز بالقصص الرومانسية والدرامية. أمثلة مشهورة تشمل \"نودامي كانتابيلي\" و\"بارادايس كيس\".\r\n5. **ميكا (Mecha)**: يركز على الروبوتات العملاقة والمعارك الفضائية. أمثلة مشهورة تشمل \"غاندام\" و\"إيفانجيليون\".\r\n\r\n### **عناصر القصة**\r\n- **البطل**: غالبًا ما يكون هناك بطل رئيسي يواجه تحديات كبيرة وينمو ويتطور على مدار القصة.\r\n- **الخصم**: الشخصيات الشريرة أو التحديات التي يجب على البطل التغلب عليها.\r\n- **العالم**: العالم الذي تدور فيه الأحداث، سواء كان خياليًا أو مستقبليًا أو مستوحى من الواقع.\r\n- **الموضوعات**: تشمل الصداقة، الشجاعة، الحب، التضحية، والعدالة.\r\n\r\n### **الإنتاج**\r\n- **الاستوديوهات**: هناك العديد من الاستوديوهات الشهيرة التي تنتج الأنمي، مثل \"ستوديو غيبلي\"، \"مادهاوس\"، و\"كيوتو أنيميشن\".\r\n- **المخرجون**: بعض المخرجين أصبحوا أيقونات في عالم الأنمي، مثل هاياو ميازاكي وماكوتو شينكاي.\r\n\r\n### **التأثير الثقافي**\r\n- **العالمية**: الأنمي أصبح له جمهور عالمي كبير، ويُترجم إلى العديد من اللغات.\r\n- **المهرجانات**: هناك مهرجانات ومعارض مخصصة للأنمي، مثل \"كوميك كون\" و\"أنمي إكسبو\".\r\n- **التأثير على الفنون الأخرى**: الأنمي أثر على العديد من الفنون الأخرى، بما في ذلك الأفلام، الألعاب، والأزياء.', NULL, NULL, 'أشتراكات أنمي', '1741200484-اشتراكات-انمي.webp', 1, '1766061269', '2024-07-20 23:56:19', '2025-09-22 13:57:17'),
(28, 1, 'مكتبه لبيع الكتب الالكترونيه-wolf station', 'تحتوي مكتبة wolf station على مجموعة من الكتب العربية و الانجليزية وغيرها من كتب مؤلفين مشهورين و مسابقات و كتب للمساعده في الاعمال التجاريه\"\"\"\"\"\"\"\"', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover books 5 love languages a little life brene brown blood meridian goodnight moon the giver comic book store of mice and men chicka chicka boom boom dante\'s inferno throne of glass series order no david dantes inferno ulysses s grant rich dad poor dad used books the secret the four agreements novel demon copperhead hitchhiker\'s guide to the galaxy animal farm book mark harlan coben neil gaiman flat stanley brown bear brown bear what do you see the sympathizer fiction ender\'s game the dark tower audio books kids books harry potter books christian books book club tomorrow and tomorrow and tomorrow remarkably bright creatures the silent patient stephen king books anne of green gables house of leaves the very hungry caterpillar percy jackson books wuthering heights frog and toad jane eyre brave new world red rising biography outliers if you give a mouse a cookie catch 22 the cat in the hat a series of unfortunate events free audio books and other stories the body keeps the score books to read kdp amazon amazon kindle books kindle store dr seuss books the summer i turned pretty book coloring books a court of mist and fury court of thorns and roses junie b jones the little prince hunger games books crime and punishment eragon chronicles of narnia used book store near me dune messiah huckleberry finn harold and the purple crayon spiderwick chronicles ar bookfinder inferno half price books near me huck finn ebook amazon com ebooks think and grow rich kindle books book nook dog man books the seven husbands of evelyn hugo twas the night before christmas shatter me booktok little free library project hail mary shatter me series colleen hoover books in order dork diaries a court of thorns and roses series ny times best sellers magic tree house geronimo stilton the secret garden throne of glass series john grisham great expectations the glass castle web novel the hate u give memoirs animorphs flowers for algernon ulysses the 7 husbands of evelyn hugo goldilocks and the three bears comic store near me tom sawyer adult comic go dog go 5 love languages list winds of winter james joyce ulysses percy jackson books in order going on a bear hunt storygraph to kill a mockingbird film free books online spotify audiobooks amazon ebooks adult coloring books harry potter audiobook reese witherspoon book club new york times best sellers book it scholastic book club 7 habits of highly effective people book recommendations the lion the witch and the wardrobe a child called it the inheritance games things we never got over seven husbands of evelyn hugo goosebumps books oh the places you ll go no longer human the secret history atlas shrugged the book thief twilight books stormlight archive autobiography harry potter books in order mistborn hungry caterpillar wonder book the bell jar the outsiders book once upon a broken heart amelia bedelia judy blume 7 husbands of evelyn hugo uncle tom\'s cabin percy jackson series and then there were none the goldfinch robert frost the road not taken nonfiction the road not taken the berenstain bears free books david goggins book amazon kindle unlimited the power of now baby books bookends epic reading ebook reader verity colleen hoover meditations marcus aurelius book binding romance books the midnight library the courage to be disliked maus graphic novels 1984 book thriller books necronomicon six of crows the cruel prince harry potter series a court of silver flames haruki murakami from blood and ash barbara kingsolver books a million near me a court of wings and ruin the picture of dorian gray things fall apart romancing mister bridgerton looking for alaska sea of tranquility scary stories to tell in the dark book ann patchett dark matter book voynich manuscript fairyloot heart of darkness slaughterhouse five the davinci code the voyage of the dawn treader used books online good books to read best books to read best books the art of seduction ugly love braiding sweetgrass good books thinking fast and slow sapiens best books of all time john grisham books lord of the rings books kristin hannah books james patterson books kindle ebooks lessons in chemistry book the book of five rings louise penny books in order crying in h mart tuesdays with morrie the invisible life of addie larue i survived books the perfect marriage coraline book agatha christie books jane austen books christian bookstore near me outlander books book cover david baldacci twisted series pilgrim\'s progress sarah j maas books archer\'s voice jack reacher books neuromancer ali hazelwood redwall the lightning thief bookcreator the time traveler\'s wife red queen the catcher in the rye infinite jest divine comedy norwegian wood the little engine that could we re going on a bear hunt divergent book the scarlet letter the jungle stephenie meyer evelyn hugo the metamorphosis strega nona jack reacher books in order jack reacher book series finnegans wake 11 22 63 open book scarlet letter spiderwick this side of paradise ar book finder the chronicles of narnia the silver chair coffee table books crucial conversations extreme ownership adult children of emotionally immature parents self help books read books online free apple books the psychology of money book of kells the way of the superior man fire and blood best audiobooks reminders of him bookshop a man called ove story online the witcher books the artist\'s way popular books the love hypothesis fantasy books nicholas sparks books love and other words classic books hunting adeline romance novels young adult books historical fiction i spy books reese\'s book club emily henry books too late colleen hoover the way of kings little women book the brothers karamazov esperanza rising a little life book kite runner bridgerton book series the great alone heroes of olympus brandon sanderson books lucy score my year of rest and relaxation velveteen rabbit the bluest eye a court of frost and starlight bridgerton books in order love you forever lightlark a tree grows in brooklyn mo willems dean koontz grimms fairy tales joy of cooking donna tartt amazon first reads little prince crescent city series wonky donkey ready player two judy moody dune books in order aristotle and dante discover the secrets of the universe fire & blood the myth of sisyphus the sun also rises a bad case of stripes shakespeare and company adult stories childhood\'s end rowley jefferson audible books online books free ebooks 12 rules for life kdp publishing best selling books gifts for book lovers book light the richest man in babylon amazon kindle store historical fiction books silmarillion the 4 agreements isbn lookup psychology of money as a man thinketh before the coffee gets cold judy blume books 5am club best fantasy books chicken soup for the soul poetry books four agreements magic tree house books midnight library nonfiction books a thousand splendid suns game of thrones books in order pride and prejudice book they both die at the end babel book sally rooney neil gaiman books the way i used to be bill bryson 9-Nov the name of the wind diana gabaldon beach read mother goose we were liars ice planet barbarians silent patient caraval book fair the giver book legends and lattes the hungry caterpillar outlander books in order games people play one hundred years of solitude andy weir david baldacci books in order the things we leave unfinished best stephen king books hatchet book the night circus wheel of time books cassandra clare holes book 48 laws of power list colson whitehead scythe book 100 years of solitude gideon the ninth madame bovary gillian flynn riley sager ve schwab the prince machiavelli ottessa moshfegh go ask alice glass castle the grapes of wrath dr seuss birthday the stranger book dune series the thorn birds angela\'s ashes bud not buddy freak the mighty jeff kinney big words stone soup young stalin free audio books online the power of positive thinking cheap books isbn codependent no more book bolt attached book best self help books it ends with us book jordan peterson books it\'s not summer without you amazon prime books brene brown books best historical fiction books the silmarillion boundaries book free kindle books outwitting the devil best romance books textbooks purpose driven life mystery books vc andrews psycho cybernetics best thriller books cs lewis books verity book laws of power', 'دورات و كتب رقميه', 'مكتبة الكتب الإلكترونية هي منصة رقمية تتيح لك الوصول إلى مجموعة واسعة من الكتب في مختلف المجالات. يمكنك من خلالها تحميل وقراءة الكتب بسهولة على جهازك الإلكتروني، سواء كان هاتفًا ذكيًا أو جهازًا لوحيًا أو حاسوبًا. \r\n\r\nتتميز هذه المكتبات بتوفيرها لمجموعة متنوعة من الكتب، بما في ذلك الروايات، الكتب التاريخية، الكتب العلمية، كتب التنمية الذاتية، والعديد من الأنواع الأخرى. بعض المكتبات الإلكترونية الشهيرة تشمل:\r\n\r\n1. **مكتبة نور**: تحتوي على آلاف الكتب العربية في مختلف المجالات، وتتيح للمستخدمين تحميل الكتب وقراءتها مجانًا¹.\r\n2. **أبجد**: توفر مكتبة أبجد آلاف الكتب والروايات العربية والعالمية المترجمة، ويمكنك تحميل الكتب وقراءتها دون الحاجة إلى الإنترنت².\r\n3. **كتبنا**: مكتبة إلكترونية تحتوي على مجموعة كبيرة من الكتب العربية المجانية في مجالات متنوعة مثل علم النفس، وتطوير الذات، والدين، والتاريخ³.\r\nبالطبع! إليك المزيد من المكتبات الإلكترونية التي قد تهمك:\r\n\r\n4. **مكتبة جوجل بلاي**: تحتوي على مجموعة ضخمة من الكتب الإلكترونية في مختلف المجالات واللغات، بما في ذلك الكتب العربية. يمكنك شراء الكتب أو تحميل بعضها مجانًا.\r\n5. **أمازون كيندل**: توفر مكتبة كيندل مجموعة واسعة من الكتب الإلكترونية، بما في ذلك الكتب العربية. يمكنك قراءة الكتب على أجهزة كيندل أو عبر تطبيق كيندل على الهواتف الذكية والأجهزة اللوحية.\r\n6. **مشروع جوتنبرج**: يحتوي على آلاف الكتب الإلكترونية المجانية في المجال العام، بما في ذلك بعض الكتب العربية الكلاسيكية.', NULL, NULL, 'دورات و كتب رقميه', '1741200505-كتب-و-دورات.webp', 1, '1766061288', '2024-07-21 05:56:50', '2025-09-05 19:30:07'),
(31, 1, 'اشتراك wolf station -  chat-gpt 4 plus', 'يوفر wolf station اشتراكات  chat gpt 4 plus الذي يعد طفره في العالم الحديث الذي يساعد في الدراسه و العمل و البرمجه بأسعار اقل من الاصليه ب 70%\"\"\"\"\"\"\"\"', 'Keyword Text chatgpd chat gptt chat gpti chat gprt wchat gpt chat gp3t chat gpt Ã§hat gpt chatgpt 4 gpt chat gpt chats gopt chat gpt chat3 gtp char chatgpt app chaat openai chat gpt free open ai chat gtp openai chatgtp open ai chatgp opan ai chat gpt open ai chat cpt openai chatgpd artificial intelligence chat gpt openai chat chatgpt openai chatgpt free online chatgpt web chat gtp open ai chat gdp open ai chap gpt openai chat cpt openai chat gdp openai chat gpt openi chat pgt openai chatgp openai chat ai gpt openchar ai chat gpt ai open ai chat gpt open aichat gpt chat gpt open ai chat gpt 3.5 open ai chats open chat gpt chat gpt 4.0 www chatgpt open ai chatgpt openai chat gpt chat openia chat gpt chat log in chat gpt free version chat openai gpt chat open gtp newchat gpt free chat gbt chat gpt mean chat gbt ai online chat gpt gptchatbot chatgpt drawing chatgpt training www chat gpt com gtpchat chat gpt company gpt ia chat chat gpt for free chat gpt coding gptbot chat gpt app download gpt chat online chat gpt examples website chat gpt open ai chatgpt app chatgpt app android free gpt chat chat gpt team hcat gpt chat gpt app android google gpt chat gpt4 chat open source chatgpt chatgpt opensource opensource chatgpt chat gpt for android chat gpt app free chat gpt download free chat gtp4 chat gbt online chat openai com app chat gbt app free chatgpt app openai chat gpt app chatgpt 3.0 chatgpt official app chatgpt full form chatgpt com chat chat gpt free app official chatgpt app chatgpt free to use openai com chatgpt chat gpt article chat gpt papers echatgpt openai gpt chat chat gpt open source i chat gpt chat gpt official website about chatgpt chat gtp com coding chat gpt chat gpt release chat gpt ios open ai gpt chat chat gpt generative ai chat openai com gpt open source chat gpt chat gpt for art aichat openai chat gpt new version chat gpt beta https openai com chatgpt chat gpt free to use chat gpt without signing up chat with gpt3 open ai chat gpt app chat gpt openai app chat gpt english gpt openai chat talk with chat gpt sign up chatgpt gpt chat open ai gpt chat com https open ai chat chat gpt c chat gpt home assistant chat gpt language chat gpt s chat gpt3 free gpt 3 ai chat chatgptbot chat gpt ai tool chat gpt on android chat openai download the chat gpt openai chatgpt android chat gpt openai com openai new chat accessing chat gpt chat gpt without sign in chat gpt app windows chat gpt sign chat gpt open al gpt chat website chat gbt download online gpt chat chat com gpt chat gpt pc chat gpt is free gpt chat web ai chat gpt 3 chat gpt 3 openai chat gpt open ai com ai chat gpt3 chat gbt openai chat gpt3 openai openai gpt 3 chat chat gpt open ai app open ai chat gpt3 open ai chat gpt 3 website for chat gpt google chat gpt ai chat gpt ai online openai com chat gpt chat gbt pro openai chat gpt 3 openai chat gpt3 ai open chat gpt chat gpt chan meaning of chat gpt open ai gpt 3 chat openai gpt3 chat original chat gpt app chat open ai chat chat gpt content writing chat gpt 3.5 app chat openai gpt chat chatgpt by open ai openai chatgpt sign up chat online gpt chatgpt from openai chat gpt ai open chat gbt chat chat gpt 3 open ai chat gpt au chat gpt g chat gpt old version chat gpt open au chat gpt open chat chat gpt3 open ai google and chat gpt gpt in chat gpt use of chat gpt using chat gpt for coding chat gpt 3 download chat gpt com chat download gpt chat chatgpt com download chatgpt 3 download chat gpt ai website chatgpt openai download chat open ai chat gpt chat gpt by openai chat openai chat gpt open ai talk chat gpt 2022 chat gpt 4 beta chat gpt coding examples chat gpt homepage chat gpt out chat gtp openai chatgpt chat openai com chatgpt open ai chat gptai chat http chat gpt https open ai chat gpt https openai com chat gpt official chat gpt website open ai and chat gpt open at chat gpt open chat openai openai chatgpt 3 openat chatgpt programming with chat gpt chat with gpt 3 ai open all chat gpt gbt3 chat chat openai chat app www openai com chat gpt chat gpt app android download chat gpt open all chat gpt real app chat gpt free download for android chat gpt how to download chat with open ai chat gpt from openai openai chat gpt app download web gpt chat chat gpt full version chat gpt openai download openai chat gpt download talk to gpt 3 ai chatgpt 3 app open gpt ai chat chatgpt download openai chat gpt type ai chat gpt in english open ai chat gpt download chap openai chat cgat openai cha gpt openai char gpt openai chart gpt openai chat chart openai com chat chat ai open gpt chat chatgpt com chat comgpt chat gbt beta chat gbt use chat got gpt chat gp3 ai chat gpt 3 chat chat gpt 3 examples chat gpt 3 how to use chat gpt 3 open source chat gpt and coding chat gpt app openai chat gpt chat openai chat gpt de open ai chat gpt from open ai chat gpt in android chat gpt open ai chat chat gpt open eye chat gpt openai android chat gpt openai chat chat gpt3 demo chat gptbot chat gtp3 openai chat open ai deutsch chat openai gpt 3 chat openai gpt com chat openai gpt3 chatgpt 3 openai chatgpt chat openai chatgpt3 openai cht openai cht openai com download chat gpt 3 google assistant chat gpt google on chat gpt gpt 3 chat openai gpt3 chat ai gpt3 chat openai gpt3 openai chat gtp chat openai open ai chat gp3 open ai chat gpt sign up open ai chat gtp3 open ai chatgpt 3 open ai com chat gpt open ai gpt3 chat open chat ai chat gpt open chat gpt3 open i chat gpt openai ai chat gpt openai char gpt openai chat cpt openai chat gp3 openai chat gpt sign up openai chat gtp3 openai chat pgt openai chat pt openai\'s new chatgpt openchat gpt3 talk to openai gpt 3 you com chat gpt', 'اشتراكات chat gpt 4 plus', 'ChatGPT هو نموذج ذكاء صناعي يستخدم التعلم العميق لإنشاء نص يشبه الإنسان استنادًا إلى الاستفسارات من المستخدمين مثلك. يعمل عن طريق التنبؤ بالكلمة التالية في النص المعطى، استنادًا إلى الأنماط التي تعلمها من كمية ضخمة من البيانات أثناء عملية التدريب. يحدث السحر أثناء عملية التدريب. ¹²', NULL, NULL, 'اشتراكات chat gpt 4 plus', '1741200622-الذكا-الاصطناعي.webp', 1, '1766061170', '2024-07-26 05:09:49', '2025-11-24 22:48:28'),
(34, 1, 'الاشتراكات العالمية - wolf station', 'يوفر wolf station اشتراكات لبرامج السوشال ميديا بأسعار منافسه و بمتناول الجميع حيث يمكنك الحصول على اشتراك اقل من الاصلي بنسبه 70% و ضمان ذهبي و استرجاع نقدي', 'Keyword Text truthsocial social media social media marketing smm marketing social media and marketing sns marketing marketing through social media smm social media marketing social networks smma social media advertising social network advertising social media and advertising social media platforms pinterest affiliate marketing gettr social media marketing agency social marketing agency black twitter social media marketing business social media management advertising on twitter real estate social network social media agency social media strategy social media marketing strategy social media influencer social media strategist chatterbait social media social marketing strategy social boosting social searcher social media sites marketing on instagram social media websites social influencer social media page social networking websites deleting social media facebook companies reddit twitter social media scheduler social media post scheduler social media planning social media growth zoho social social marketing zoho social media facebook and instagram twitter post social listening social media content creator buffer social media social media posting social media campaign facebook post scheduler new social media platform truth social website top social media platforms true social media popular social media platforms largest social media platforms hootsuite pricing social media analytics social media search social media marketing services media marketing social media search by email payingsocialmediajobs instagram ad cost curated social social marketing services trending on social media facebook twitter instagram twitter smma agency social media finder instagram influencers social media specialist social media companies paid social media social media platforms list facebook instagram social media sites list social networks list social media websites list no social media media monitoring social media management companies social media consultant social media marketing companies social media marketing near me social media influencer marketing social media engagement social media marketing firm new social media most popular social media most popular social networks trumps platform social media monitoring social media management platforms social media marketing for small business linkedin post scheduler social media for business social media content meta instagram paid social media advertising social media optimization social advertising twitter alternative social media and business facebook sean parker sprout social pricing hootsuite alternative social media marketing agency for small business real estate social media posts truth social media meetedgar social media branding social media digital marketing tiktok social media social platforms digital and social media marketing top 50 social media sites digital marketing and social media marketing instagram company most popular social media platforms hi5 social media social post top social media top social media sites popular social media sites decentralized social first social media platform reddit snapchat real estate social media marketing social media management pricing social media services social media metrics social media content strategy social champ twitter marketing social networking sites social media marketing agency near me facebook alternative social media marketing world social media presence follow us on social media media platforms my space social media google social media most used social media media platform use of social media tribel social media social media and seo positive of social media myspace social media old social media sites twitter media viewer danah boyd disconnect instagram from facebook impression linkedin social dilemma netflix social handles best social media scheduler social mention smma business social media listening post scheduler social media tracker social media reporting social media expert social viral social media platforms for business social media marketing platforms social media for small business paid social social media management agency linkedin page social media customer service social sites instagram meta all social media platforms social blade instagram alternative to facebook organic social media media strategy metricool pricing social media handling engagement posts for social media social media engagement posts jab jab jab right hook vero social media bereal social media organic social digital influencers tiktok twitter alexis barreyat facebook whistleblower snapchat youtube social media management packages facebook marketing strategy social media competitor analysis hootsuite social media social media marketing packages business instagram buffer social media management social media agency near me social media advertising cost b2b social media marketing social media advertising companies social networking service top social media influencers parler social media best social media pinterest analytics social media networks gen z and social media gen z social media bebo social media disneyland hacked essena o neill facebook reddit six degrees social media view instagram online hootsuite plans awario social media freelancer social media promotion social media aggregator hootsuite cost social crm best social media marketing agency social media management service hubspot social media best social media marketing companies twitter growth social media best practices social media ad best social media campaigns best social media platforms community management social media instagram social media social media content marketing social websites social media profiles social media channels all social media facebook social media popular social media social customer service rumble social media social media communication most used social media platforms social media and content marketing social content marketing decentralized social media sites like twitter explain social media marketing social media and communication social web social media is toxic media of advertising deleting all social media labor day social media posts old social media snapchat twitter tristan tate instagram twitter youtube vk social media hootsuite insights hootsuite analytics social listening platforms social media dashboard get real instagram followers social media packages instagram marketing agency social media creator real estate social media canva social media scheduler social media marketing specialist social media marketing campaign social media photographer online social media marketing social media search engine social strategy social media pr social media measurement meta social media different social media platforms top 100 social media sites conservative social media media metrics alternative social media instagram tiktok best twitter alternative social media names first social media lil fizz onlyfans social blade twitter social analytics social media followers top social media marketing companies linkedin social media social media marketing cost social media marketing pricing social media seo enterprise social network social media copywriting find social media profiles social media goals social media updates social media links parlor social media top social media marketing agencies social media roi social media outlets top 10 social media youtube to instagram pinterest creator friendster social media anti social media mediadata tik tok 18 twitter twitter tik tok instagram marketing service sprout social media social media help smm services social media insights hootsuite amplify radian6 social media marketing proposal social media proposal social monitoring b2b social media best social media marketing social media marketing management social media toolkit media analytics social media marketing analytics online influencer sites like facebook truth social platform social ecommerce tiktok facebook social e commerce media campaign truth social platforms social campaign facebook tiktok tribal social media whitelisting social media social media topic major social media platforms social media technology facebook and instagram icons famous social network site instagram snapchat old social media platforms orkut social media sync facebook and instagram twitter likes not showing twitter takeover smma marketing white label social media management facebook marketing company best social media platforms for business instagram campaign social media marketing consultant best social media for business social media designer social media lead generation organic social media marketing social media marketing instagram successful social media campaigns find social media media intelligence digital marketing instagram best social media advertising facebook alternative for adults social media integration interactive social media posts social network marketing social marketing campaign path social media youth and social media hive social media social media community social branding list of all social media platforms social media is good social channels korean social media youtube social media twitter media anonymous social media apple social media facebook snapchat sc social media social media toxic twitter tiktok 18 best instagram scheduler socialoomph instagram management paid social agency grow your socials coursera social media marketing hootsuite dashboard facebook advertising company agorapulse pricing best smm paid social advertising hubspot social media marketing media toolkit social media marketing 101 social metrics using social media for business using social media for marketing paidsocialmediajobs social media 101 paid social media marketing social media for dummies social media targeting trending social media platforms ugc social media basics of social media marketing social pros social content truth social network social media carousel paid social marketing top 10 social media platforms of social media in social media twitch social media clubhouse social media social media awareness social media world amazon social media best alternative to twitter new twitter alternative the social media sns social media advertisers leaving twitter linkedin twitter reddit social media social media is tt social media smm followers social media marketing agency pricing the social media growth open source social network facebook social media marketing social media marketing expert icuc social smm specialist social followers social media intelligence social media crisis management zoho social pricing social media solutions tiktok platform open source social media advertising through social media adobe social media local social media marketing web3 social media twitter social media mewe social media instagram platform social media crisis facebook network online social network viral media on social media organic media disconnected facebook find twitter id first social media site netflix social media pinterest facebook timothy armoo twitter for you youtube media hootsuite instagram hootsuite linkedin social media management proposal most popular social media platforms 2022 social media campaign strategy digital marketing linkedin social media marketing for dummies social media advertising strategy social media hub professional social media platforms pinterest social media minds social network getter social media social media landscape', 'الاشتراكات العالمية', 'z', NULL, NULL, 'الاشتراكات العالمية', '1741200261-الاشتراكات-العالميه.webp', 1, '1766061350', '2024-08-04 00:28:30', '2025-08-02 23:06:50'),
(38, 1, 'خدمات بالسوشيال ميديا - wolf station', 'يوفر wolf station خدمات السوشيال ميديا من زياده متابعين و استرجاع حسابات و توثيق الانستا بأقل الاسعار و مع خبراء فريق wolf station التقنيين تصبح تجربتك لا مثيل لها', 'Keyword Text instagram ig instagram+ instagramlogin instagram download ig download instagram view insta downloader picuki ig view iganony instagram video download storysaver instanavigation storiesig imginn instagram c instagram come instagram down bre tiesi free instagram followers free ig followers instagram app ig app instagram website free ig likes instastories shade room ig shade room instagram instagram search instagram model instagram to mp4 maria gjieli taylor swift instagram instagram followers ig followers rachel bush instagram sign up instagram photo download pixwox ig photo download deuxmoi twicsy instagram customer service insta feet instastory amirah dyme drake ig drake instagram instagram kim kardashian kim kardashian ig buzzoid instagram advertising instagram live ig live instastalker picnob snap insta jen selter snap instagram igstories storydownloader bianca censori instagram chrisean rock instagram emma kotos instagram kylie jenner kylie jenner ig selter instagram likes instasave 50 cent ig 50 cent instagram akademiks ig blueface instagram insta profile view kanye west ig most followed people on instagram sofia bevarly thetayjean view insta instagram followers tracker instagram hacked inflact selena gomez instagram amberdyme beyonce instagram cardi b instagram hilde osland jennifer lopez instagram kayla nicole instagram nicki minaj ig nicki minaj instagram free followers view private instagram instagram sign in megan thee stallion instagram anapaulasaenz diakimeko doja cat instagram jenna ortega instagram kourtney kardashian instagram margot robbie instagram mia khalifa ig rubi rose instagram sveta bilyalova watch insta instagram shop insta shop glassagram instagram unfollowers most instagram followers highest instagram followers jennifer aniston instagram sumner stroh storysaver net amanda bynes instagram billie eilish instagram brittany mahomes instagram gena tew instagram rihanna meghan markle instagram neighborhood talk ig photodump picuki instagram rihanna ig salma hayek instagram sofia vergara instagram snoopreport instagram app download instagram lite instagram profile instagram video download video ig sssinstagram instagram profile downloader ig profile yostagram aishahsofey andrea abeli anna kochanius chris brown instagram dua lipa instagram emily ratajkowski instagram genie exum hailey bieber instagram ig lite insta profile downloader instagramdp kendall jenner instagram khloe kardashian instagram megan fox instagram saveig sydney sweeney instagram zendaya instagram get instagram followers instagram marketing instagram apk instagram influencer instagram online gramhir instadownloader ig apk onsite ig private instagram jlo instagram jessie james decker instagram alicja_ab alysia magen ariana grande instagram bridale22 brittany aldean instagram carlin bates instagram ciara instagram claudia tihan gal gadot instagram hilary duff instagram instagram followers buy instagram sexy instastory view jennifer lawrence instagram josie bates instagram justin bieber instagram kaley cuoco instagram kanye instagram katie bates instagram lillywuxox oliviacastaxx paige spiranac instagram theodora moutinho real instagram followers instagram likes free www instagram instander instagram music my instagram storysaver net app adam mosseri andrew tate instagram ashley graham instagram bad bunny instagram beth stern instagram corinna kopf instagram courteney cox instagram insta tv instagram mp4 jackie oshry jungkook instagram lana del rey instagram lil miquela maarebeaar olivia rodrigo instagram riley reid instagram snoop dogg instagram storysaver instagram get free instagram followers instagram filters bookstagram insta photo the rock instagram storyviewer instagram video downloader online vanessa hudgens instagram alyssa bates instagram ariella nyssa baddie winkle bhad bhabie instagram camila cabello instagram elizabeth olsen instagram emily elizabeth instagram emma watson instagram erin bates instagram fatherkels greatfon insta downloader online insta video downloader online instagram down detector instagram news isabel may instagram jennifer garner instagram julianne kissinger karol g instagram kate beckinsale instagram kelly ripa instagram kevin systrom kim k instagram lebron james instagram lil durk instagram lolobe4 millie bobby brown instagram nelly instagram olivia dunne instagram shakira instagram smihub tom brady instagram tori roloff instagram yuprntae fake instagram followers install instagram my instagram was hacked instalooker instagram page igtv instagram browser iglookup instagram camera instagram desktop igexport on instagram insta ig instastories watch igdownloader storyinsta instastalk kate hudson instagram addison rae instagram anna delvey instagram annelese milton belle delphine instagram carrie underwood instagram chris evans instagram chrissy teigen instagram christina hall instagram christine brown instagram courtney clenney instagram demi rose instagram elon musk instagram emma stone instagram hailee steinfeld instagram halle berry instagram igviewer instagram down today janelle brown instagram jennifer love hewitt instagram joe rogan instagram julia rose instagram liv morgan instagram miley cyrus instagram natalia garibotto nba youngboy instagram nina dobrev instagram pink instagram ryan gosling instagram scarlett johansson instagram sommer ray instagram sozzlepopp storiesig net wwe instagram instagram shopping instagram tracker famoid free followers instagram layout takipcimx facebook instagram instagram profile search get free instagram likes serena williams instagram instavideosave storyig lisa rinna instagram alexa bliss instagram amouranth instagram angela white instagram ava addams instagram bella hadid instagram bianca ghezzi blac chyna instagram blake lively instagram brandi love instagram britney instagram charleston white instagram chloe saxon cristiano ronaldo instagram deepika padukone instagram demi lovato instagram eminem instagram estelle berglin halsey instagram hot instagram imginn instagram insta ru instagram messi irina shayk instagram jailyne ojeda instagram jay z instagram jeremy renner instagram jessica simpson instagram kaia gerber instagram kate middleton instagram kris jenner instagram kristen stewart instagram lizzo instagram paris hilton instagram picku instagram sam heughan instagram vanessa bryant instagram viktoria odintcova violet myers instagram ye instagram instagram business instagram followers app web instagram instagram messenger instagram creator follow us on instagram igram download nike instagram gwen stefani instagram casey anthony instagram charli d amelio instagram conor mcgregor instagram dove cameron instagram elizabeth hurley instagram gigi hadid instagram hilaria baldwin instagram igstoryviewer insta watch instagram picuki instagram twitter j cole instagram jessy hartel katy perry instagram keanu reeves instagram kendra lust instagram lana rhoades instagram lisa ig lisa instagram loreanofficial lori harvey instagram mandy rose instagram mia goth instagram nikki bella instagram pete davidson ig pikdo priyanka chopra instagram recently deleted instagram reese witherspoon instagram sara jay instagram shannen doherty instagram teresa giudice instagram the game instagram theo james instagram tom holland instagram yanet garcia instagram get likes on instagram meta instagram instagram app install viralyft instagram register 50 free instagram likes instadownload offset instagram fake instagram old instagram abella danger instagram alisha lehmann instagram amber heard instagram ana de armas instagram anuel aa instagram azealia banks instagram dani daniels instagram dina denoire eva mendes instagram gabby petito instagram genie exum onlyfans holly luyah iggy azalea instagram instagram down twitter instagram top 9 jake paul instagram jamie dornan instagram jason momoa instagram jennette mccurdy instagram jessica alba instagram john cena instagram johnny sins instagram lady gaga instagram lena paul instagram maluma instagram mariah carey instagram mia malkova instagram mia woodhall michael jordan instagram mike krieger paige vanzant instagram ryan reynolds instagram sandra bullock instagram shiloh jolie pitt instagram travis barker instagram young thug instagram idigic followmeter instagram followers free app instagram download for android privateinsta free instagram instagram co instagram explore instahack instagram for mac instagram mobile instagram video download mp4 insta downloader apk alexandra daddario instagram bts instagram bts v instagram dakota johnson instagram emma mackey instagram gwyneth paltrow instagram henry cavill instagram igfont instagram wikipedia instalkr itsannemoore jennie instagram jeon jong seo instagram joe keery instagram julia fox instagram katie sigmond instagram kelly stafford instagram kevin durant instagram lindsay lohan instagram lizakovalenkoo logan paul instagram madelyn cline instagram mila kunis instagram nicolette shea instagram quavo instagram rachel mcadams instagram rose instagram sasha banks instagram shania perrett snaptik instagram the weeknd instagram tommy lee instagram top nine instagram travis scott instagram trisha paytas instagram v instagram meta business suite instagram gbinsta', 'خدمات بالسوشيال ميديا', '.', NULL, NULL, 'خدمات بالسوشيال ميديا', '1741200541-خدمات سوشيال ميديا.webp', 1, '1766061405', '2024-08-08 22:09:31', '2025-08-02 23:55:15');
INSERT INTO `cats` (`cat_id`, `home_id`, `title`, `describe`, `kyword`, `name`, `text`, `cost`, `le`, `url`, `img`, `is_active`, `updated`, `created_at`, `updated_at`) VALUES
(39, 1, 'العاب الكترونية - wolf station', 'يوفر wolf station العاب الكترونيه لمنصات مثل ستيم و اكس بوكس و بلايستيشن وغيرها من المنصات بأسعار ناريه و جوده عاليه و طرق رسميه تسمح لك بتوسعه تجربتك في الجيمنج', 'Keyword Text gaming games solitaire fortnite minecraft coolmathgames five nights at freddy\'s chumba casino ps5 nintendo switch pokemon raider steam playstation 5 sudoku x box geometry dash video game baldur\'s gate 3 mario play station starfield gta 6 snake word unscrambler xbox series x among us elden ring chess minesweeper snake game xbox series s pc nintendo switch games ninja destiny 2 spider solitaire poppy playtime poki game just dance gorilla tag crosswords fallout aarp games blox fruit escape room free games playstation 4 pokemon cards valorant ps5 games gta 5 tetris lol xbox cloud gaming dragon ball z sonic the hedgehog jackbox tv gta5 now gg roblox word finder cookie clicker luckyland slots the last of us honkai star rail mahjong apex legends gamestop near me pac man my singing monsters destiny dr disrespect gaming pc gaming laptop ps5 controller league of legends subway surfers dnd beyond d&d beyond retro bowl dinosaur game freecell card games fall guys cyberpunk 2077 stardew valley mortal kombat fallout 4 pokemon showdown ps4 ps5 console hogwarts legacy xbox game pass war thunder escape rooms near me sims 4 gta spades dungeons and dragons pokemon go assassin\'s creed mirage rainbow six siege warframe d&d fallout 76 ninja kids 1v1 lol nitrotype call of duty modern warfare 3 geoguessr tekken 8 waffle game mad max online games diablo 4 xbox one xbox controller cloud gaming solitaire games star citizen overwatch 2 stumble guys ps store sea of thieves ghost of tsushima rocket league resident evil family feud run 3 world of solitaire 5 letter word now gg red dead redemption 2 lego star wars god of war ragnarok puzzle world of warcraft pokemon scarlet and violet dice google games god of war animal crossing word search dnd clash of clans overwatch warzone football games assassin\'s creed escape from tarkov tic tac toe pokÃ©mon scarlet and violet cyberpunk skyrim twisted metal terraria undertale 1v1 solitaire 247 silent hill google pac man minecraft skins tf2 google pacman nerdle agar io f95 zone nintendo switch lite ps4 controller roblox gift card playstation plus switch games ps plus jigsaw puzzle pokemon center uno zelda mario kart multiversus chess online street fighter 6 wows warhammer halo infinite hello neighbor slither io five nights at freddy\'s security breach payday 3 no man\'s sky yandere simulator smash karts sonic 3 itch io wordle website the witcher sonic the hedgehog 3 fallout new vegas snake google minecraft mod google doodle games garticphone free online games call of duty modern warfare 2 splatoon 3 modern warfare 2 ps4 games cs go car games playstation network forza horizon 5 wii xbox 360 diablo iv nintendo 64 csgo roblox studio solitaire online klondike solitaire gta v sims farming simulator 22 the sims 4 call of duty warzone super smash bros ultimate game stores ark beamng drive garry\'s mod solitaire google counter strike global offensive n64 dayz elder scrolls online flappy bird project zomboid runescape cult of the lamb cod modern warfare 2 kingdom hearts riotgames dead by daylight hollow knight subnautica doom bloodborne pikmin melon playground shadow the hedgehog hitman paperio phasmophobia castlevania google tic tac toe steamunlocked typeracer minecraft house red dead redemption fifa 23 steam gift card disney dreamlight valley zelda tears of the kingdom games to play backgammon tears of the kingdom sonic frontiers final fantasy 16 super mario bros fun games mtg xbox games 2 player games diablo gran turismo 7 shooting games final fantasy gta san andreas lego batman assassin\'s creed valhalla spades online resident evil 4 luigi\'s mansion 3 marvel strike force typing games need for speed battlefield 2042 splatoon play solitaire grand theft auto v euchre grand theft auto donkey kong billiards tomb raider amanda the adventurer hell let loose krunker monster hunter kbh games talking tom tarkov batman arkham knight for honor fortnite shop choo choo charles omori borderlands hide and seek world war z lara croft titanfall 2 fortnite gg five m alan wake gta vi 247 games fnaf 2 warframe market dordle gloom warzone meta candy crush raid shadow legends nintendo switch controller math games xbox one x jedi survivor gotham knights mario kart 8 deluxe xbox live bubble shooter solitaire free nintendo ds new xbox casino world horizon forbidden west sudoku online dying light 2 mahjong game call of duty mobile play games call of duty modern warfare super mario odyssey prey far cry 6 wizard101 ps3 io games animal crossing new horizons wii u vegas world super smash bros gamecube soccer games gta 5 online cribbage uncharted papa\'s games google feud roblox games snake io horror games ark survival evolved street fighter little nightmares fortnite skins overcooked mario and luigi assassin\'s creed odyssey death stranding game stop near me persona 5 bayonetta 7 days to die dark souls cod modern warfare bendy rdr2 hearts online mega man valheim roblox now gg brawlhalla word wipe manor lords mahjong 247 reddit games fallout 3 dragon\'s dogma r games cyberpunk edgerunners fnaf 4 steam db scott cawthon hero wars minecraft server ps5 digital edition xbox x luckyland casino lego city xbox store arcade games pokemon scarlet vr games classic solitaire free solitaire games nintendo 3ds best ps5 games fireboy and watergirl gameboy maze mario party minecraft education fable 3ds mario odyssey two player games ffxiv sonic 2 ps vita ps2 papa\'s freezeria fortnite battle royale spider man miles morales vbucks gta online ping pong hearts card game rpg guitar hero pogs avalanche game amazon luna lol esports beat saber ubisoft connect gang beasts sekiro warzone mobile jurassic world evolution 2 nier automata dota 2 far cry 5 pokemon unite grand theft auto online borderlands 3 sons of the forest gta 4 pogo games bendy and the ink machine deep rock galactic resident evil 2 metal gear solid monster hunter world heretic showdown grand theft auto 6 until dawn mtg spoilers fortnite battle pass detective pikachu elder scrolls 6 silent hill 2 disco elysium stalker dota2 half life thief geometry dash 2.2 win every game the abyss smite black myth wukong freecell 247 yandere ultrakill slots roulette xbox gift card forge of empires xbox one controller psvr2 dreamlight valley world of tanks madden 23 unreal engine ps4 pro pokemon violet word games ps5 headset star wars jedi survivor kids games xbox s dead island 2 ps5 price gaming mouse unreal engine 5 the legend of zelda tears of the kingdom best nintendo switch games zelda breath of the wild sudoku puzzles', 'العاب الكترونية', '.', NULL, NULL, 'العاب الكترونية', '1741200321-العاب-الكترونيه.webp', 1, '1766061308', '2024-08-09 00:24:25', '2025-08-31 13:06:54'),
(41, 1, 'عملات الالعاب - wolf station', 'يوفر لكم wolf station عملات الالعاب في جميع منصات الاعاب و بأرخص الاسعار و بطرق رسميه و بأسعار اقل ب 70% حيث درسنا حاجه اللاعبين الى عملات الالعاب بسعر مثالي', 'Keyword Text,Competition,Competition Index,Search Volume,Low Top Page Bid,High Top Page Bid ps4,LOW,19,3600,0.06,0.56 playstation 4,MEDIUM,34,1300,0.10,0.33 ps remote play,LOW,2,1000,0.01,0.10 ps4 slim,LOW,15,720,, ps 4 slim,LOW,15,720,, ps4 pro,LOW,18,590,, ps4games,LOW,23,480,0.03,0.28 ps4 stores,MEDIUM,35,390,, gta 5 ps4,LOW,22,320,, ps4 fat,LOW,6,320,, spider man 2 ps4,LOW,30,320,, gta 5 playstation 4,LOW,22,320,, the amazing spider man 2 ps4,LOW,30,320,, ps 4 fat,LOW,6,320,, ps4 remote play,LOW,4,260,0.01,0.06 ce 34335 8,LOW,0,260,, tekken 7 ps4,LOW,16,210,, tony hawk ps4,UNSPECIFIED,0,210,, playstation 4 pro,LOW,22,170,, ps 4 pro,LOW,22,170,, playstation 4pro,LOW,22,170,, playstation 4 slim,LOW,23,140,, call of duty ps4,LOW,22,140,, the last of us remastered,LOW,16,140,, call of duty modern warfare ps4,LOW,17,140,, roblox ps4,LOW,1,140,, infamous second son,LOW,1,140,, cod modern warfare ps4,LOW,17,140,, cod mw ps4,LOW,17,140,, ps4pkg,LOW,0,140,, fifa 23 ps4,MEDIUM,52,110,, dualshock 4,LOW,30,110,, elden ring ps4,LOW,30,110,, gran turismo 7 ps4,LOW,15,110,, gta ps4,MEDIUM,34,110,, uncharted 4 ps4,LOW,12,110,, grand theft auto ps4,MEDIUM,34,110,, grand theft auto v ps4,MEDIUM,34,110,, playstation control,MEDIUM,64,110,, returnal ps4,LOW,14,110,, elden ring ps 4,LOW,30,110,, battlefield hardline ps4,UNSPECIFIED,0,110,, ps vr 2,MEDIUM,61,90,0.03,0.88 god of war ps4,LOW,23,90,, gta v ps4,LOW,30,90,, uncharted the nathan drake collection,LOW,20,90,, playstation remote play,LOW,4,90,, gta 6 ps4,LOW,5,90,, transformers ps4,LOW,21,90,, ps4 ps5,LOW,11,90,, god of war ps 4,LOW,23,90,, gtav ps4,LOW,30,90,, god of war ragnarok ps4,LOW,25,70,, ps4 price,LOW,21,70,, horizon forbidden west ps4,LOW,25,70,, forza horizon 5 ps4,LOW,32,70,, spider man miles morales ps4,MEDIUM,34,70,, fortnite ps4,LOW,12,70,, crash bandicoot ps4,LOW,32,70,, tomb raider ps4,LOW,29,70,, ratchet and clank ps4,LOW,5,70,, rainbow six siege ps4,LOW,10,70,, god of war ragnarok ps 4,LOW,25,70,, sekiro shadows die twice ps4,LOW,14,70,, my playstation,LOW,3,70,, final fantasy 7 remake ps4,LOW,4,70,, ps4 console price,LOW,21,70,, crash bandicoot n sane trilogy ps4,LOW,32,70,, ps4 cd,LOW,22,70,, final fantasy vii remake ps4,LOW,4,70,, ratchet & clank ps4,LOW,5,70,, cod warzone ps4,LOW,6,70,, ce 34878 0,LOW,0,70,, karo218,LOW,0,70,, call of duty modern warfare 2 ps4,MEDIUM,34,50,, modern warfare 2 ps4,MEDIUM,34,50,, sony playstation 4,LOW,23,50,, it takes two ps4,LOW,11,50,, ghost of tsushima ps4,LOW,13,50,, resident evil 4 remake ps4,MEDIUM,35,50,, resident evil 4 ps4,LOW,6,50,, mortal kombat ps4,LOW,25,50,, gta 4 ps4,LOW,24,50,, dualshock,LOW,24,50,, days gone ps4,LOW,0,50,, gta san andreas ps4,LOW,12,50,, the crew 2 ps4,LOW,18,50,, pes 2021 ps4,LOW,12,50,, crash ps4,LOW,33,50,, cod modern warfare 2 ps4,MEDIUM,34,50,, sony 4,LOW,14,50,, the last guardian,LOW,0,50,, pubg ps4,LOW,0,50,, san andreas ps4,LOW,12,50,, valorant ps4,LOW,1,50,, playstation online assistant,LOW,0,50,, ps remote,LOW,5,50,, killzone shadow fall,LOW,0,50,, killzone ps4,LOW,0,50,, gta sa ps4,LOW,12,50,, ce 30005 8,LOW,0,50,, ps4 archives,LOW,0,50,, ps4 rom,LOW,0,50,, hogwarts legacy ps4,LOW,10,40,, fifa 22 ps4,LOW,31,40,, the last of us ps4,LOW,11,40,, sony ps4,LOW,1,40,, playstation 4 price,LOW,26,40,, the last of us 2 ps4,LOW,26,40,, gran turismo ps4,LOW,15,40,, a way out ps4,LOW,21,40,, call of duty black ops 2 ps4,LOW,24,40,, deadpool ps4,LOW,10,40,, call of duty ww2 ps4,MEDIUM,35,40,, assassin\'s creed mirage ps4,LOW,11,40,, fall guys ps4,LOW,5,40,, snow runner ps4,LOW,22,40,, bratz ps4,UNSPECIFIED,0,40,, playstation 4 fat,LOW,7,40,, cod ww2 ps4,MEDIUM,35,40,, driveclub ps4,LOW,31,40,, ice age ps4,UNSPECIFIED,0,40,, ps4 red dead redemption 2,LOW,1,40,, playstation vr 2,MEDIUM,39,30,, ps4 vr,MEDIUM,51,30,, cyberpunk 2077 ps4,LOW,31,30,, uncharted ps4,MEDIUM,44,30,, far cry 6 ps4,LOW,10,30,, wwe 2k23 ps4,LOW,7,30,, snowrunner ps4,LOW,16,30,, resident evil ps4,LOW,11,30,, playstation vr ps4,MEDIUM,48,30,, need for speed heat ps4,LOW,33,30,, jump force ps4,LOW,4,30,, gta trilogy ps4,LOW,13,30,, bloodborne ps4,LOW,4,30,, hitman ps4,LOW,30,30,, pes 2023 ps4,LOW,0,30,, honkai star rail ps4,LOW,0,30,, sea of thieves ps4,LOW,6,30,, rocket league ps4,LOW,0,30,, playstation slim,LOW,19,30,, gta iv ps4,LOW,18,30,, rayman legends ps4,LOW,4,30,, ace combat 7 ps4,HIGH,71,30,, watch dogs 2 ps4,LOW,22,30,, gta online ps4,LOW,30,30,, marvel avengers ps4,LOW,6,30,, battlefield 1 ps4,LOW,17,30,, dreams ps4,LOW,0,30,, gta 5 online ps4,HIGH,100,30,, tekken 8 ps4,LOW,7,30,, marvel spider man 2 ps4,LOW,17,30,, apex legends ps4,LOW,0,30,, ps4 forza horizon 4,LOW,23,30,, the playroom ps4,LOW,0,30,, ce 33992 6,LOW,0,30,, ce 38612 0,LOW,0,30,, ps4 windows,LOW,0,30,, su 42118 6,LOW,0,30,, ps4 console,LOW,28,20,, playstation 4 console,LOW,28,20,, fifa 2023 ps4,MEDIUM,40,20,, ps4 fifa 23,UNSPECIFIED,0,20,, ps4 remote,MEDIUM,39,20,, fifa ps4,MEDIUM,49,20,, ps4 near me,LOW,2,20,, sonic ps4,MEDIUM,34,20,, ps4 joystick,MEDIUM,47,20,, sekiro ps4,LOW,22,20,, assassin\'s creed valhalla ps4,LOW,11,20,, black ops 2 ps4,LOW,17,20,, ps4 slim 500gb,MEDIUM,36,20,, rust ps4,LOW,24,20,, cuphead ps4,LOW,5,20,, playstation pro,LOW,11,20,, call of duty vanguard ps4,LOW,0,20,, wwe 2k22 ps4,UNSPECIFIED,0,20,, sackboy ps4,LOW,2,20,, hitman 3 ps4,LOW,5,20,, ps4 control,MEDIUM,66,20,, spyro ps4,LOW,0,20,, assassin\'s creed ps4,MEDIUM,36,20,, resident evil village ps4,LOW,14,20,, battlefield 2042 ps4,LOW,4,20,, fifa 21 ps4,LOW,9,20,, paw patrol ps4,MEDIUM,57,20,, ufc ps4,LOW,23,20,, destiny 2 ps4,LOW,11,20,, mortal kombat 11 ps4,LOW,10,20,, street fighter ps4,LOW,9,20,, godzilla ps4,LOW,2,20,, wwe ps4,LOW,6,20,, silent hill ps4,LOW,3,20,, fifa playstation 4,MEDIUM,49,20,, bus simulator ps4,LOW,17,20,, a plague tale requiem ps4,LOW,19,20,, god of war 3 ps4,LOW,0,20,, resident evil 2 ps4,LOW,0,20,, playstation vr price,MEDIUM,43,20,, mafia ps4,LOW,21,20,, ps4 1tb slim,LOW,13,20,, doom ps4,LOW,0,20,, nfs heat ps4,LOW,7,20,, the last of us remastered ps4,LOW,21,20,, dragon ball ps4,LOW,8,20,, twisted metal ps4,LOW,0,20,, god of war 3 remastered,LOW,1,20,, avatar ps4,LOW,3,20,, gran turismo sport ps4,LOW,14,20,, battlefield ps4,MEDIUM,39,20,, one piece ps4,LOW,14,20,, batman arkham knight ps4,LOW,0,20,, sony ps4 dualshock,LOW,14,20,, ctr ps4,LOW,29,20,, ghost recon ps4,MEDIUM,46,20,, ps4 slim 1 tb,LOW,13,20,, outlast ps4,LOW,13,20,, bully ps4,LOW,0,20,, sleeping dogs ps4,LOW,9,20,, my little pony ps4,UNSPECIFIED,0,20,, the last of us part ii ps4,LOW,32,20,, hitman 2 ps4,LOW,14,20,, efootball 2023 ps4,UNSPECIFIED,0,20,, modern warfare 3 ps4,HIGH,79,20,, mortal kombat xl ps4,LOW,0,20,, gta vice city ps4,LOW,6,20,, mafia 3 ps4,LOW,0,20,, watch dogs ps4,LOW,20,20,, star wars battlefront ps4,LOW,0,20,, call of duty modern warfare remastered ps4,LOW,14,20,, battlefield 4 ps4,LOW,2,20,, dragon ball xenoverse 2 ps4,LOW,0,20,, mortal kombat x ps4,LOW,3,20,, tony hawk pro skater 1 2 ps4,UNSPECIFIED,0,20,, nacon revolution pro 2,LOW,12,20,, ben 10 ps4,LOW,0,20,, god of war remastered ps4,UNSPECIFIED,0,20,, god of war 3 remastered ps4,LOW,0,20,, pes 2018 ps4,MEDIUM,49,20,, inside ps4,LOW,0,20,, astro\'s playroom ps4,LOW,0,20,, ce 32930 7,LOW,0,20,, ce 36329 3,LOW,0,20,, red dead redemption 1 ps4,LOW,0,20,, su 41333 4,LOW,0,20,, vigor ps4,LOW,0,20,, warface ps4,LOW,0,20,, ps4 for sale,MEDIUM,34,10,, ps4 new,MEDIUM,50,10,, playstation 4 for sale,LOW,0,10,, madden 23 ps4,UNSPECIFIED,0,10,, playstation 5 vr,HIGH,69,10,, diablo 4 ps4,LOW,0,10,, nba 2k23 ps4,MEDIUM,43,10,, stray ps4,LOW,2,10,, playstation 4 new,LOW,21,10,, god of war ragnarok collector\'s edition,LOW,0,10,, ps4 console for sale,MEDIUM,34,10,, buy ps4,LOW,21,10,, nhl 23 ps4,UNSPECIFIED,0,10,, fifa 23 playstation 4,UNSPECIFIED,0,10,, ps4 black friday deals,UNSPECIFIED,0,10,, ps4 power cord,MEDIUM,45,10,, ps4 hogwarts legacy,UNSPECIFIED,0,10,, guitar hero ps4,LOW,0,10,, ps4 1tb,MEDIUM,60,10,, ps4 vr bundle,LOW,29,10,, fifa23 ps4,LOW,0,10,, ps4 console new,UNSPECIFIED,0,10,, farming simulator 22 ps4,UNSPECIFIED,0,10,, cheap ps4,MEDIUM,43,10,, ps4 black friday,UNSPECIFIED,0,10,, ps4 pro 1tb,UNSPECIFIED,0,10,, fifa 23 ultimate edition ps4,UNSPECIFIED,0,10,, playstation vr bundle,UNSPECIFIED,0,10,, new ps4 console,UNSPECIFIED,0,10,, ps4 god of war ragnarok,UNSPECIFIED,0,10,, jedi survivor ps4,LOW,0,10,, 2k23 ps4,UNSPECIFIED,0,10,, miles morales ps4,LOW,8,10,, playstation 4 vr,LOW,29,10,, f1 2022 ps4,UNSPECIFIED,0,10,, ps4 amazon,MEDIUM,43,10,, just dance ps4,LOW,26,10,, sony dualshock 4,LOW,29,10,, sonic frontiers ps4,UNSPECIFIED,0,10,, playstation 4 1tb,LOW,0,10,, ps4 bundle,LOW,6,10,, hogwarts ps4,LOW,23,10,, ps4 pro price,LOW,1,10,, cod mw2 ps4,LOW,0,10,, ps4 pro new,MEDIUM,38,10,, vr for ps4,HIGH,86,10,, best buy ps4,HIGH,100,10,, star wars jedi survivor ps4,LOW,0,10,, mario kart ps4,LOW,7,10,, playstation 4 pro 1tb,LOW,0,10,, buy playstation 4,UNSPECIFIED,0,10,, ps4 for sale near me,UNSPECIFIED,0,10,, sony playstation vr,UNSPECIFIED,0,10,, nba2k23 ps4,LOW,14,10,, ps4 kontroller,UNSPECIFIED,0,10,, playstation 4 console for sale,LOW,0,10,, fifa 23 ps4 digital,UNSPECIFIED,0,10,, ps4 wall mount,HIGH,89,10,, ps4 dualshock,MEDIUM,54,10,, ps4 pro for sale,UNSPECIFIED,0,10,, ps4 backbone,UNSPECIFIED,0,10,, dualshock 4 v2,LOW,0,10,, the quarry ps4,UNSPECIFIED,0,10,, fifa points ps4,UNSPECIFIED,0,10,, cheap ps4 console,HIGH,100,10,, riders republic ps4,LOW,0,10,, disney dreamlight valley ps4,UNSPECIFIED,0,10,, ps4 cost,LOW,19,10,, playstation 4 slim 1tb,LOW,32,10,, brand new ps4,UNSPECIFIED,0,10,, f1 23 ps4,LOW,11,10,, control freaks ps4,LOW,25,10,, sony playstation 4 stores,UNSPECIFIED,0,10,, hogwarts legacy deluxe edition ps4,UNSPECIFIED,0,10,, best buy playstation 4,MEDIUM,36,10,, ragnarok ps4,LOW,10,10,, ps4 online,LOW,0,10,, f1 2023 ps4,UNSPECIFIED,0,10,, ufc 4 ps4,UNSPECIFIED,0,10,, cheap playstation 4,UNSPECIFIED,0,10,, strike pack ps4,HIGH,100,10,, playstation 4 remote,MEDIUM,48,10,, playstation 4 black friday,UNSPECIFIED,0,10,, hogwarts legacy playstation 4,UNSPECIFIED,0,10,, callisto protocol ps4,UNSPECIFIED,0,10,, fifa 23 ps4 ultimate edition,UNSPECIFIED,0,10,, fifa 23 ps 4,UNSPECIFIED,0,10,, scuf ps4,LOW,0,10,, fifa 2022 ps4,UNSPECIFIED,0,10,, playstation remote,LOW,27,10,, sony playstation 4 slim,LOW,6,10,, playstation 4 fifa 23,UNSPECIFIED,0,10,, backbone ps4,UNSPECIFIED,0,10,, ps4 pro console,UNSPECIFIED,0,10,, cyberpunk ps4,LOW,13,10,, ps 5 vr,MEDIUM,57,10,, saints row ps4,LOW,24,10,, buy ps4 console,LOW,21,10,, modern warfare ps4,UNSPECIFIED,0,10,, ps4 deals,LOW,5,10,, ps4 nba 2k23,UNSPECIFIED,0,10,, gow ragnarok ps4,UNSPECIFIED,0,10,, dead space ps4,LOW,0,10,, sony playstation 4 pro,HIGH,86,10,, dreamlight valley ps4,LOW,0,10,, ps4 500gb,LOW,32,10,, dayz ps4,LOW,0,10,, star wars ps4,LOW,19,10,, playstation 4 amazon,LOW,21,10,, ps4 remote control,LOW,0,10,, psp 4,LOW,2,10,, the last of us part 1 ps4,UNSPECIFIED,0,10,, ps4 cloud gaming,LOW,0,10,, call of duty mw2 ps4,LOW,0,10,, ps4 for sale cheap,UNSPECIFIED,0,10,, lego star wars ps4,LOW,3,10,, just dance 2022 ps4,UNSPECIFIED,0,10,, playstation 4 vr bundle,UNSPECIFIED,0,10,, playstation 4 power cord,MEDIUM,43,10,, ps4 ebay,LOW,0,10,, playstation 4 bundle,UNSPECIFIED,0,10,, pokemon ps4,LOW,25,10,, nacon ps4,LOW,32,10,, call of duty modern warfare ii ps4,UNSPECIFIED,0,10,, skate 3 ps4,UNSPECIFIED,0,10,, ps4 1 tb,UNSPECIFIED,0,10,, the callisto protocol ps4,UNSPECIFIED,0,10,, fifa 2023 playstation 4,HIGH,71,10,, diablo 3 ps4,UNSPECIFIED,0,10,, playstation 4 near me,LOW,11,10,, fifa 23 ps4 price,HIGH,71,10,, madden 23 playstation 4,UNSPECIFIED,0,10,, sony dualshock 4 v2,LOW,0,10,, ps4 membership,HIGH,100,10,, farming simulator ps4,LOW,14,10,, scuf impact,UNSPECIFIED,0,10,, playstation wallet top up,UNSPECIFIED,0,10,, zelda ps4,LOW,0,10,, lego ps4,LOW,4,10,, madden ps4,UNSPECIFIED,0,10,, sniper elite 5 ps4,LOW,0,10,, ps4 fifa 22,UNSPECIFIED,0,10,, the last of us part 2 ps4,LOW,10,10,, construction simulator ps4,LOW,29,10,, ps4 2k23,UNSPECIFIED,0,10,, minecraft dungeons ps4,UNSPECIFIED,0,10,, nba 2k22 ps4,UNSPECIFIED,0,10,, fifa 23 psn,LOW,29,10,, jurassic world evolution 2 ps4,MEDIUM,38,10,, diablo ps4,LOW,0,10,, mario kart playstation 4,UNSPECIFIED,0,10,, ps4 cena,UNSPECIFIED,0,10,, nhl 22 ps4,UNSPECIFIED,0,10,, fifa 23 for ps4,UNSPECIFIED,0,10,, atomic heart ps4,UNSPECIFIED,0,10,, ps4 pro power cord,HIGH,86,10,, ps4 playstation,LOW,0,10,, ps4 bundle deals,UNSPECIFIED,0,10,, play station four,UNSPECIFIED,0,10,, nba ps4,HIGH,100,10,, farming simulator 23 ps4,UNSPECIFIED,0,10,, ps4 stray,UNSPECIFIED,0,10,, ps4 kamera,UNSPECIFIED,0,10,, tekken ps4,MEDIUM,49,10,, football manager ps4,MEDIUM,50,10,, madden 22 ps4,UNSPECIFIED,0,10,, ebay playstation 4,UNSPECIFIED,0,10,, final fantasy 16 ps4,LOW,29,10,, forspoken ps4,UNSPECIFIED,0,10,, ps4 fan,HIGH,93,10,, ps4 scuf,LOW,21,10,, modern warfare 2 playstation 4,UNSPECIFIED,0,10,, playstation power cord,HIGH,100,10,, playstation 4 slim 500gb,LOW,0,10,, multiversus ps4,LOW,0,10,, nhl ps4,UNSPECIFIED,0,10,, call of duty cold war ps4,LOW,0,10,, ps4 move,LOW,14,10,, guardians of the galaxy ps4,UNSPECIFIED,0,10,, need for speed most wanted ps4,MEDIUM,43,10,, the forest ps4,LOW,0,10,, god of war playstation 4,LOW,8,10,, nba 2023 ps4,LOW,29,10,, playstation 4 500gb,LOW,0,10,, among us ps4,LOW,2,10,, ps4 new releases,UNSPECIFIED,0,10,, mafia trilogy ps4,LOW,4,10,, lego star wars the skywalker saga ps4,UNSPECIFIED,0,10,, skylanders ps4,UNSPECIFIED,0,10,, dark souls trilogy ps4,UNSPECIFIED,0,10,, nacon revolution unlimited,LOW,24,10,, evil west ps4,LOW,0,10,, la noire ps4,LOW,10,10,, ps4 f1 2022,UNSPECIFIED,0,10,, final fantasy ps4,LOW,11,10,, mlb the show 22 ps4,UNSPECIFIED,0,10,, jedi fallen order ps4,UNSPECIFIED,0,10,, ps4 fifa23,UNSPECIFIED,0,10,, sifu ps4,LOW,0,10,, playstation dualshock 4,HIGH,67,10,, dead space remake ps4,UNSPECIFIED,0,10,, avengers ps4,LOW,0,10,, god of war ps4 ragnarok,UNSPECIFIED,0,10,, just dance playstation 4,LOW,7,10,, nba 23 ps4,UNSPECIFIED,0,10,, ncaa 14 ps4,LOW,14,10,, call of duty playstation 4,LOW,20,10,, playstation 4 joystick,HIGH,93,10,, thrustmaster ps4,UNSPECIFIED,0,10,, ps4 dualshock 4,UNSPECIFIED,0,10,, fight night champion ps4,LOW,20,10,, fifa 23ps4,UNSPECIFIED,0,10,, ps4 gran turismo 7,UNSPECIFIED,0,10,, buy ps4 pro,UNSPECIFIED,0,10,, ps4 elden ring,LOW,26,10,, way of the hunter ps4,UNSPECIFIED,0,10,, ps4 cord,UNSPECIFIED,0,10,, hello neighbor 2 ps4,HIGH,100,10,, ps4 farming simulator 22,HIGH,71,10,, formula 1 ps4,HIGH,100,10,, halo ps4,UNSPECIFIED,0,10,, resident evil 3 ps4,LOW,0,10,, god of war ragnarok playstation 4,UNSPECIFIED,0,10,, far cry 5 ps4,MEDIUM,36,10,, ps4vr,UNSPECIFIED,0,10,, skylanders trap team ps4,UNSPECIFIED,0,10,, gta playstation 4,MEDIUM,62,10,, doom eternal ps4,LOW,0,10,, ps4 digital edition,LOW,0,10,, naruto ps4,LOW,21,10,, crash bandicoot 4 ps4,LOW,0,10,, ps4 horizon forbidden west,UNSPECIFIED,0,10,, planet coaster ps4,LOW,0,10,, overcooked ps4,LOW,13,10,, ps4 slim price,LOW,14,10,, rayman ps4,LOW,0,10,, ps4 spider man miles morales,LOW,0,10,, playstation remote control,LOW,0,10,, assassin\'s creed odyssey ps4,LOW,18,10,, a ps4,UNSPECIFIED,0,10,, playstation 4 for sale near me,UNSPECIFIED,0,10,, hello neighbor ps4,UNSPECIFIED,0,10,, god of war collection ps4,LOW,0,10,, sonic playstation 4,UNSPECIFIED,0,10,, logitech g923 ps4,UNSPECIFIED,0,10,, little big planet ps4,LOW,10,10,, high on life ps4,LOW,6,10,, medal of honor ps4,HIGH,67,10,, ps4 fifa 2023,MEDIUM,57,10,, dead island ps4,UNSPECIFIED,0,10,, psn fifa 23,UNSPECIFIED,0,10,, fifa 23 ps4 ps5,UNSPECIFIED,0,10,,', 'عملات الالعاب2', '.', NULL, NULL, 'عملات الالعاب2', '1741200596-عملات-الالعاب.webp', 1, '1766061201', '2024-08-14 00:49:00', '2025-11-24 22:46:31'),
(58, 1, 'بوسترات FIFA PLAYERS | بوسترات لاعبي كرة القدم بجودة عالية', 'اكتشف مجموعة بوسترات FIFA PLAYERS لعشاق كرة القدم، بتصميمات مميزة وجودة طباعة عالية تناسب الغرف والمكاتب والهدايا. اطلب الآن أفضل بوسترات اللاعبين المفضلين لديك.', 'بوسترات فيفا, بوسترات لاعبين, FIFA PLAYERS, بوسترات كرة قدم, صور لاعبي كرة القدم, بوستر لاعب, بوسترات رياضية, بوسترات حائط', 'FIFA PLAYERS', 'اكتشف مجموعة مميزة من بوسترات لاعبي فيفا لعشاق كرة القدم والتصميمات الرياضية. \r\nنوفر بوسترات بجودة عالية وتفاصيل واضحة تناسب غرف الشباب، المكاتب، وأماكن الجيمنج.\r\n\r\n✅ تصميمات متنوعة لأشهر لاعبي كرة القدم\r\n✅ جودة طباعة ممتازة وألوان قوية\r\n✅ مناسبة كهدية لعشاق الكرة\r\n✅ مقاسات متعددة تناسب جميع المساحات\r\n\r\nاختر بوستر لاعبك المفضل وابدأ في تجهيز مكانك بستايل رياضي مميز.', NULL, NULL, 'fifa-players', '1771966232-fifa-players.webp', 1, NULL, '2026-02-24 20:39:26', '2026-02-24 22:50:32');

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

DROP TABLE IF EXISTS `chats`;
CREATE TABLE `chats` (
  `chat_id` bigint(20) UNSIGNED NOT NULL,
  `user_send` varchar(255) DEFAULT NULL,
  `user_to` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chats`
--

INSERT INTO `chats` (`chat_id`, `user_send`, `user_to`, `created_at`, `updated_at`) VALUES
(6, '7', '4', '2024-03-22 01:04:10', '2024-03-22 01:04:10'),
(7, '7', '6', '2024-03-22 01:06:20', '2024-03-22 01:06:20'),
(8, '4', '6', '2024-03-22 01:06:36', '2024-03-22 01:06:36'),
(9, NULL, '4', '2024-07-30 22:29:36', '2024-07-30 22:29:36'),
(10, NULL, '6', '2024-08-05 10:32:15', '2024-08-05 10:32:15'),
(11, '4', '5', '2025-10-08 07:35:28', '2025-10-08 07:35:28'),
(12, '4', '1', '2025-10-08 07:35:35', '2025-10-08 07:35:35');

-- --------------------------------------------------------

--
-- Table structure for table `chat_cons`
--

DROP TABLE IF EXISTS `chat_cons`;
CREATE TABLE `chat_cons` (
  `chat_con_id` bigint(20) UNSIGNED NOT NULL,
  `chat_id` bigint(20) DEFAULT NULL,
  `user_send` varchar(255) DEFAULT NULL,
  `user_to` varchar(255) DEFAULT NULL,
  `tayb` varchar(255) DEFAULT NULL,
  `text` text DEFAULT NULL,
  `see` varchar(255) DEFAULT NULL,
  `see_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chat_cons`
--

INSERT INTO `chat_cons` (`chat_con_id`, `chat_id`, `user_send`, `user_to`, `tayb`, `text`, `see`, `see_at`, `created_at`, `updated_at`) VALUES
(28, 8, '4', '6', 'text', 'المستخدم الاول انا بولا', '1', '2024-03-22 01:29:51', '2024-03-22 01:29:25', '2024-03-22 01:29:51'),
(29, 8, '6', '4', 'text', 'رسالة', '1', '2024-03-22 01:58:51', '2024-03-22 01:48:24', '2024-03-22 01:58:51'),
(30, 7, '7', '6', 'text', 'تاني رسالة', '1', '2024-03-22 01:58:41', '2024-03-22 01:48:51', '2024-03-22 01:58:41'),
(31, 7, '7', '6', 'text', 'تالت رسالة من المستخدم التاني', '1', '2024-03-22 01:58:41', '2024-03-22 01:49:04', '2024-03-22 01:58:41'),
(32, 6, '7', '4', 'text', 'تالت رسالة', '1', '2024-03-22 01:59:17', '2024-03-22 01:50:06', '2024-03-22 01:59:17'),
(33, 6, '7', '4', 'text', 'ايه الاخبار', '1', '2024-03-22 01:59:17', '2024-03-22 01:57:50', '2024-03-22 01:59:17'),
(34, 8, '6', '4', 'text', 'عامل ايه', '1', '2024-03-22 01:58:51', '2024-03-22 01:58:10', '2024-03-22 01:58:51'),
(35, 8, '4', '6', 'text', 'الحمدلله', '1', '2024-03-22 21:40:27', '2024-03-22 01:59:04', '2024-03-22 21:40:27'),
(36, 6, '4', '7', 'text', 'رسالة', NULL, NULL, '2024-03-22 02:00:09', '2024-03-22 02:00:09'),
(37, 8, '4', '6', 'text', 'السلام عليكم', '1', '2024-03-22 21:40:27', '2024-03-22 21:38:58', '2024-03-22 21:40:27'),
(38, 9, NULL, '4', 'text', NULL, NULL, NULL, '2024-10-29 22:45:32', '2024-10-29 22:45:32'),
(39, 8, '4', '6', 'text', ',ugd;l hgsghl', NULL, NULL, '2024-11-06 02:33:22', '2024-11-06 02:33:22'),
(40, 9, NULL, '4', 'text', NULL, NULL, NULL, '2024-11-08 15:32:48', '2024-11-08 15:32:48'),
(41, 10, NULL, '6', 'text', NULL, NULL, NULL, '2024-11-08 16:34:18', '2024-11-08 16:34:18'),
(42, 9, NULL, '4', 'text', NULL, NULL, NULL, '2025-02-07 07:16:26', '2025-02-07 07:16:26'),
(43, 9, NULL, '4', 'text', NULL, NULL, NULL, '2025-02-17 15:46:53', '2025-02-17 15:46:53'),
(44, 10, NULL, '6', 'text', NULL, NULL, NULL, '2025-02-17 19:34:27', '2025-02-17 19:34:27'),
(45, 9, NULL, '4', 'text', NULL, NULL, NULL, '2025-02-20 08:56:48', '2025-02-20 08:56:48'),
(46, 10, NULL, '6', 'text', NULL, NULL, NULL, '2025-03-11 05:16:53', '2025-03-11 05:16:53'),
(47, 10, NULL, '6', 'text', NULL, NULL, NULL, '2025-05-27 16:10:16', '2025-05-27 16:10:16'),
(48, 9, NULL, '4', 'text', NULL, NULL, NULL, '2025-06-02 08:15:54', '2025-06-02 08:15:54');

-- --------------------------------------------------------

--
-- Table structure for table `collections`
--

DROP TABLE IF EXISTS `collections`;
CREATE TABLE `collections` (
  `collection_id` bigint(20) UNSIGNED NOT NULL,
  `home_id` int(50) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `describe` text DEFAULT NULL,
  `kyword` longtext DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `text` longtext DEFAULT NULL,
  `cost` varchar(255) DEFAULT NULL,
  `le` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `collection_cons`
--

DROP TABLE IF EXISTS `collection_cons`;
CREATE TABLE `collection_cons` (
  `collectioncon_id` bigint(20) UNSIGNED NOT NULL,
  `post_id` int(20) DEFAULT NULL,
  `collection_id` int(20) DEFAULT NULL,
  `shoo` varchar(255) DEFAULT NULL,
  `instok` varchar(255) DEFAULT NULL,
  `updated` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `collection_cons`
--

INSERT INTO `collection_cons` (`collectioncon_id`, `post_id`, `collection_id`, `shoo`, `instok`, `updated`, `created_at`, `updated_at`) VALUES
(22, 107, 4, '1', '1', '1753366935', '2024-07-22 22:26:02', '2025-07-25 00:22:15'),
(23, 100, 5, '1', '1', '1762792870', '2024-07-22 22:27:19', '2025-11-11 01:41:10'),
(26, 297, 6, '1', '1', '1762985009', '2024-08-30 05:46:10', '2025-11-13 07:03:29'),
(27, 294, 6, '1', '1', '1748800210', '2024-08-30 05:54:06', '2025-06-02 03:50:10'),
(28, 295, 6, '1', '1', '1750537364', '2024-08-30 05:54:25', '2025-06-22 06:22:44'),
(29, 291, 6, '1', '1', '1758855294', '2024-08-30 05:54:34', '2025-09-26 12:54:54'),
(30, 289, 6, '1', '1', '1755097340', '2024-08-30 05:54:39', '2025-08-14 01:02:20'),
(31, 287, 6, '1', '1', '1755284574', '2024-08-30 05:54:51', '2025-08-16 05:02:54'),
(32, 329, 6, '1', '1', '1750195606', '2024-08-30 05:55:00', '2025-06-18 07:26:46'),
(33, 327, 6, '1', '1', '1762906745', '2024-08-30 05:55:10', '2025-11-12 09:19:05'),
(34, 326, 6, '1', '1', '1758971986', '2024-08-30 05:56:15', '2025-09-27 21:19:46'),
(36, 241, 6, '1', '1', '1759050239', '2024-08-30 05:56:55', '2025-09-28 19:03:59'),
(37, 325, 6, '1', '1', '1762052885', '2024-08-30 05:57:00', '2025-11-02 12:08:05'),
(38, 324, 6, '1', '1', '1759056572', '2024-08-30 05:57:07', '2025-09-28 20:49:32'),
(39, 319, 6, '1', '1', '1750666428', '2024-08-30 05:57:13', '2025-06-23 18:13:48'),
(40, 323, 6, '1', '1', '1760294045', '2024-08-30 05:57:19', '2025-10-13 04:34:05'),
(41, 322, 6, '1', '1', '1761967550', '2024-08-30 05:57:35', '2025-11-01 12:25:50'),
(42, 321, 6, '1', '1', '1748816782', '2024-08-30 05:58:00', '2025-06-02 08:26:22'),
(43, 320, 6, '1', '1', '1755236731', '2024-08-30 05:58:09', '2025-08-15 15:45:31'),
(44, 318, 6, '1', '1', '1761660111', '2024-08-30 05:58:17', '2025-10-29 00:01:51'),
(45, 317, 6, '1', '1', '1759026322', '2024-08-30 05:58:26', '2025-09-28 12:25:22'),
(46, 316, 6, '1', '1', '1748788267', '2024-08-30 06:00:10', '2025-06-02 00:31:07'),
(48, 314, 6, '1', '1', '1752560443', '2024-08-30 06:00:23', '2025-07-15 16:20:43'),
(49, 313, 6, '0', '0', '1760432401', '2024-08-30 06:00:31', '2025-10-14 19:00:01'),
(50, 312, 6, '1', '1', '1760442204', '2024-08-30 06:00:35', '2025-10-14 21:43:24'),
(51, 311, 6, '1', '1', '1758812904', '2024-08-30 06:01:12', '2025-09-26 01:08:24'),
(52, 310, 6, '1', '1', '1762673478', '2024-08-30 06:01:17', '2025-11-09 16:31:18'),
(53, 309, 6, '1', '1', '1755042009', '2024-08-30 06:01:27', '2025-08-13 09:40:09'),
(54, 308, 6, '1', '1', '1762925335', '2024-08-30 06:01:35', '2025-11-12 14:28:55'),
(55, 307, 6, '1', '1', '1752589673', '2024-08-30 06:01:40', '2025-07-16 00:27:53'),
(56, 306, 6, '1', '1', '1750446558', '2024-08-30 06:01:49', '2025-06-21 05:09:18'),
(57, 305, 6, '1', '1', '1757432592', '2024-08-30 06:02:01', '2025-09-10 01:43:12'),
(58, 304, 6, '1', '1', '1758773561', '2024-08-30 06:02:14', '2025-09-25 14:12:41'),
(59, 303, 6, '1', '1', '1748808790', '2024-08-30 06:02:19', '2025-06-02 06:13:10'),
(60, 302, 6, '1', '1', '1748783448', '2024-08-30 06:03:11', '2025-06-01 23:10:48'),
(61, 301, 6, '1', '1', '1761996506', '2024-08-30 06:03:18', '2025-11-01 20:28:26'),
(62, 300, 6, '1', '1', '1762699323', '2024-08-30 06:03:24', '2025-11-09 23:42:03'),
(63, 299, 6, '1', '1', '1758755678', '2024-08-30 06:03:30', '2025-09-25 09:14:38'),
(64, 298, 6, '1', '1', '1743006901', '2024-08-30 06:03:46', '2025-03-27 01:35:01'),
(65, 296, 6, '1', '1', '1756985738', '2024-08-30 06:03:54', '2025-09-04 21:35:38'),
(66, 293, 6, '1', '1', '1759035069', '2024-08-30 06:04:01', '2025-09-28 14:51:09'),
(67, 292, 6, '0', '0', '1759137969', '2024-08-30 06:04:09', '2025-09-29 19:26:09'),
(68, 290, 6, '1', '1', '1758915475', '2024-08-30 06:04:15', '2025-09-27 05:37:55'),
(69, 288, 6, '1', '1', '1748789191', '2024-08-30 06:04:35', '2025-06-02 00:46:31'),
(70, 286, 6, '1', '1', '1754449302', '2024-08-30 06:04:43', '2025-08-06 13:01:42'),
(71, 281, 6, '1', '1', '1760337582', '2024-08-30 06:04:51', '2025-10-13 16:39:42'),
(72, 282, 6, '1', '1', '1758942876', '2024-08-30 06:05:19', '2025-09-27 13:14:36'),
(73, 284, 6, '1', '1', '1762596703', '2024-08-30 06:05:34', '2025-11-08 19:11:43'),
(74, 283, 6, '1', '1', '1755072068', '2024-08-30 06:05:45', '2025-08-13 18:01:08'),
(75, 285, 6, '1', '1', '1750216202', '2024-08-30 06:05:58', '2025-06-18 13:10:02'),
(76, 280, 6, '1', '1', '1752179300', '2024-08-30 06:09:31', '2025-07-11 06:28:20'),
(79, 278, 6, '1', '1', '1762233941', '2024-08-30 06:10:19', '2025-11-04 14:25:41'),
(80, 275, 6, '1', '1', '1763113470', '2024-08-30 06:10:26', '2025-11-14 18:44:30'),
(81, 277, 6, '1', '1', '1760071140', '2024-08-30 06:10:31', '2025-10-10 14:39:00'),
(82, 264, 6, '1', '1', '1760327316', '2024-08-30 06:10:41', '2025-10-13 13:48:36'),
(83, 276, 6, '1', '1', '1760204357', '2024-08-30 06:10:51', '2025-10-12 03:39:17'),
(84, 268, 6, '1', '1', '1756875012', '2024-08-30 06:11:05', '2025-09-03 14:50:12'),
(85, 269, 6, '1', '1', '1757396970', '2024-08-30 06:11:14', '2025-09-09 15:49:30'),
(86, 273, 6, '1', '1', '1763202925', '2024-08-30 06:11:19', '2025-11-15 19:35:25'),
(87, 274, 6, '1', '1', '1762148417', '2024-08-30 06:11:30', '2025-11-03 14:40:17'),
(89, 267, 6, '1', '1', '1755242666', '2024-08-30 06:11:53', '2025-08-15 17:24:26'),
(90, 272, 6, '1', '1', '1758753909', '2024-08-30 06:12:25', '2025-09-25 08:45:09'),
(91, 214, 6, '1', '1', '1761871291', '2024-08-30 06:12:30', '2025-10-31 09:41:31'),
(93, 246, 6, '1', '1', '1759087602', '2024-08-30 06:12:46', '2025-09-29 05:26:42'),
(94, 245, 6, '1', '1', '1760483625', '2024-08-30 06:12:53', '2025-10-15 09:13:45'),
(95, 243, 6, '1', '1', '1759138644', '2024-08-30 06:13:05', '2025-09-29 19:37:24'),
(97, 209, 6, '1', '1', '1757163068', '2024-08-30 06:13:18', '2025-09-06 22:51:08'),
(98, 210, 6, '1', '1', '1762406596', '2024-08-30 06:13:22', '2025-11-06 14:23:16'),
(101, 297, 6, '0', '0', '1750638607', '2024-08-31 19:27:28', '2025-06-23 10:30:07'),
(102, 304, 6, '0', '0', '1751933232', '2024-08-31 19:27:33', '2025-07-08 10:07:12'),
(103, 299, 6, '0', '0', '1762981039', '2024-08-31 19:27:45', '2025-11-13 05:57:19'),
(104, 303, 6, '0', '0', '1758953964', '2024-08-31 19:27:51', '2025-09-27 16:19:24'),
(105, 302, 6, '0', '0', '1760448670', '2024-08-31 19:27:58', '2025-10-14 23:31:10'),
(106, 301, 6, '0', '0', '1762384516', '2024-08-31 19:28:03', '2025-11-06 08:15:16'),
(107, 300, 6, '0', '0', '1743020253', '2024-08-31 19:28:10', '2025-03-27 05:17:33'),
(108, 293, 6, '0', '0', '1755091648', '2024-08-31 19:28:17', '2025-08-13 23:27:28'),
(109, 288, 6, '0', '0', '1760384186', '2024-08-31 19:28:22', '2025-10-14 05:36:26'),
(110, 294, 6, '0', '0', '1759255537', '2024-08-31 19:28:32', '2025-10-01 04:05:37'),
(111, 295, 6, '0', '0', '1760330429', '2024-08-31 19:28:37', '2025-10-13 14:40:29'),
(112, 291, 6, '0', '0', '1760443747', '2024-08-31 19:28:42', '2025-10-14 22:09:07'),
(113, 291, 6, '0', '0', '1760074872', '2024-08-31 19:28:43', '2025-10-10 15:41:12'),
(114, 289, 6, '0', '0', '1760458278', '2024-08-31 19:28:49', '2025-10-15 02:11:18'),
(115, 296, 6, '0', '0', '1755409394', '2024-08-31 19:28:55', '2025-08-17 15:43:14'),
(116, 292, 6, '0', '0', '1762977372', '2024-08-31 19:29:03', '2025-11-13 04:56:12'),
(117, 290, 6, '0', '0', '1756926034', '2024-08-31 19:29:10', '2025-09-04 05:00:34'),
(118, 310, 6, '0', '0', '1761640178', '2024-08-31 19:29:16', '2025-10-28 18:29:38'),
(119, 312, 6, '0', '0', '1750331353', '2024-08-31 19:29:27', '2025-06-19 21:09:13'),
(120, 313, 6, '0', '0', '1750435155', '2024-08-31 19:29:32', '2025-06-21 01:59:15'),
(121, 311, 6, '0', '0', '1756967197', '2024-08-31 19:29:37', '2025-09-04 16:26:37'),
(122, 309, 6, '0', '0', '1762233128', '2024-08-31 19:30:05', '2025-11-04 14:12:08'),
(123, 308, 6, '0', '0', '1755231792', '2024-08-31 19:30:20', '2025-08-15 14:23:12'),
(124, 307, 6, '0', '0', '1755183609', '2024-08-31 19:30:40', '2025-08-15 01:00:09'),
(125, 306, 6, '0', '0', '1750531739', '2024-08-31 19:30:47', '2025-06-22 04:48:59'),
(126, 197, 6, '0', '0', '1749764224', '2024-08-31 19:32:35', '2025-06-13 07:37:04'),
(127, 198, 6, '0', '0', '1754330977', '2024-08-31 19:32:44', '2025-08-05 04:09:37'),
(128, 199, 6, '0', '0', '1762729455', '2024-08-31 19:32:50', '2025-11-10 08:04:15'),
(129, 200, 6, '0', '0', '1763068851', '2024-08-31 19:32:59', '2025-11-14 06:20:51'),
(130, 201, 6, '0', '0', '1758776157', '2024-08-31 19:33:05', '2025-09-25 14:55:57'),
(133, 275, 6, '0', '0', '1750452677', '2024-08-31 19:33:25', '2025-06-21 06:51:17'),
(134, 277, 6, '0', '0', '1750563935', '2024-08-31 19:33:32', '2025-06-22 13:45:35'),
(135, 276, 6, '0', '0', '1757161730', '2024-08-31 19:33:39', '2025-09-06 22:28:50'),
(136, 268, 6, '0', '0', '1758945065', '2024-08-31 19:33:50', '2025-09-27 13:51:05'),
(137, 269, 6, '0', '0', '1762582365', '2024-08-31 19:33:56', '2025-11-08 15:12:45'),
(138, 273, 6, '0', '0', '1762345043', '2024-08-31 19:34:02', '2025-11-05 21:17:23'),
(139, 274, 6, '0', '0', '1750574732', '2024-08-31 19:34:08', '2025-06-22 16:45:32'),
(141, 267, 6, '1', '1', '1748779500', '2024-08-31 19:34:56', '2025-06-01 22:05:00'),
(142, 272, 6, '1', '1', '1757196232', '2024-08-31 19:35:01', '2025-09-07 08:03:52'),
(143, 264, 6, '0', '0', '1748783656', '2024-08-31 19:35:09', '2025-06-01 23:14:16'),
(144, 265, 6, '1', '1', '1762327690', '2024-08-31 19:35:16', '2025-11-05 16:28:10'),
(145, 266, 6, '1', '1', '1762055208', '2024-08-31 19:35:22', '2025-11-02 12:46:48'),
(146, 209, 6, '1', '1', '1757206866', '2024-08-31 19:35:30', '2025-09-07 11:01:06'),
(147, 210, 6, '1', '1', '1758711824', '2024-08-31 19:35:36', '2025-09-24 21:03:44');

-- --------------------------------------------------------

--
-- Table structure for table `coments`
--

DROP TABLE IF EXISTS `coments`;
CREATE TABLE `coments` (
  `coment_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tayeb` varchar(255) DEFAULT NULL,
  `text` varchar(300) DEFAULT NULL,
  `post_id` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `rate` int(20) DEFAULT NULL,
  `shoo` int(20) DEFAULT NULL,
  `updated` varchar(222) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coments`
--

INSERT INTO `coments` (`coment_id`, `user_id`, `tayeb`, `text`, `post_id`, `img`, `rate`, `shoo`, `updated`, `created_at`, `updated_at`) VALUES
(14, 7, 'post', 'lorem', '99', '1713538129-1711595800-ليموزين التجمع الخامس.jpg', 0, NULL, '1748338240', '2024-04-17 17:53:06', '2025-05-27 19:30:40'),
(15, 7, 'post', 'lorem', '99', '1713538129-1711595800-ليموزين التجمع الخامس.jpg', 2, 1, '1748329758', '2024-04-19 12:47:38', '2025-05-27 17:09:18'),
(16, 7, 'post', 'lorem', '98', '1713538129-1711595800-ليموزين التجمع الخامس.jpg', 3, NULL, '1749737156', '2024-04-19 12:50:39', '2025-06-13 00:05:56'),
(17, 7, 'post', 'lorem', '98', '1713540001-1711595772-خدمة vip.jpg', 5, 1, '1749751357', '2024-04-19 12:56:23', '2025-06-13 04:02:37'),
(20, 7, 'post', 'lorem', '103', '1713540001-1711595772-خدمة vip.jpg', 1, 1, '1748307581', '2024-04-19 13:41:28', '2025-05-27 10:59:41'),
(23, 5, 'post', 'lorem', '100', '1713540001-1711595772-خدمة vip.jpg', 3, NULL, '1749777165', '2024-04-19 15:19:02', '2025-06-13 11:12:45'),
(26, 7, 'post', 'lorem', '99', '1713540001-1711595772-خدمة vip.jpg', 4, NULL, '1748309601', '2024-04-22 09:16:47', '2025-05-27 11:33:21'),
(27, 5, 'post', 'lorem', '103', '1713787819-catt_1.webp', 4, NULL, '1748287374', '2024-04-22 11:07:01', '2025-05-27 05:22:54'),
(28, 5, 'post', 'lorem', '103', '1713787006-BPbofO8qlv9J9cm22XtpWhW9TGksp8686qCcg2zE.webp', 3, NULL, '1749749745', '2024-04-22 11:56:46', '2025-06-13 03:35:45'),
(30, 5, 'helpnew', 'lorem', '103', '1713787819-catt_1.webp', 4, NULL, '1746899007', '2024-04-22 12:10:19', '2025-05-11 03:43:27'),
(31, 5, 'post', 'lorem', '103', '1713788411-customer-experience.gif', 2, 1, '1746867687', '2024-04-22 12:20:11', '2025-05-10 19:01:27'),
(32, 5, 'post', 'lorem', '100', '1713789746-customer-experience.gif', 2, 1, '1750644853', '2024-04-22 12:42:27', '2025-06-23 12:14:13'),
(33, 7, 'post', 'lorem', '104', '1713797705-customer-experience.gif', 5, 1, '1754270053', '2024-04-22 14:55:05', '2025-08-04 11:14:13'),
(34, 7, 'post', 'lorem', '98', '1713800918-customer-experience.gif', 4, 1, '1749741651', '2024-04-22 15:48:38', '2025-06-13 01:20:51'),
(43, 9, 'post', 'lorem', '100', '1713874886-catt_1.webp', 3, 1, '1749741248', '2024-04-23 12:21:26', '2025-06-13 01:14:08'),
(44, 9, 'post', 'lorem', '100', '1713874972-blog-image-5.jpg', 2, NULL, '1750868818', '2024-04-23 12:22:52', '2025-06-26 02:26:58'),
(45, 9, 'post', 'lorem', '99', '', 2, NULL, '1751796748', '2024-04-23 12:40:55', '2025-07-06 20:12:28'),
(46, 9, 'post', 'lorem', '99', '', 3, NULL, '1752313064', '2024-04-23 12:41:19', '2025-07-12 19:37:44'),
(47, 9, 'post', 'lorem', '99', '1713876103-catt_1.webp', 4, NULL, '1746871394', '2024-04-23 12:41:43', '2025-05-10 20:03:14'),
(48, 5, 'post', 'lorem', '104', '1714382621-dollar.png', 1, NULL, '1748327978', '2024-04-29 10:23:41', '2025-05-27 16:39:38'),
(49, 5, 'post', 'new', '96', '1714391045-catt_1.webp', 3, NULL, '1746847623', '2024-04-29 12:44:05', '2025-05-10 13:27:03'),
(50, 5, 'post', 'happy', 'post', '1714391248-car_3.png', 3, NULL, '1746887341', '2024-04-29 12:47:28', '2025-05-11 00:29:01'),
(51, 5, 'post', 'www', '98', '1714392158-car_3.png', 5, 1, '1748309924', '2024-04-29 13:02:38', '2025-05-27 11:38:44'),
(52, 5, 'post', 'ddd', '98', '1714392330-car_2.png', 2, 1, '1749764507', '2024-04-29 13:05:30', '2025-06-13 07:41:47'),
(53, 5, 'post', 'happy', '2', '1714392561-car_2.png', 2, NULL, '1746866961', '2024-04-29 13:09:21', '2025-05-10 18:49:21'),
(54, 5, 'post', 'ddd', '99', '1714395309-catt_1.webp', 1, NULL, '1748353518', '2024-04-29 13:55:10', '2025-05-27 23:45:18'),
(55, 5, 'blog', 'happy', '2', '1714395465-blog-image-5.jpg', 4, 1, '1748293006', '2024-04-29 13:57:45', '2025-05-27 06:56:46'),
(56, 5, 'blog', 'happy', '1', '1714911795-BPbofO8qlv9J9cm22XtpWhW9TGksp8686qCcg2zE.webp', 1, NULL, '1748330972', '2024-05-05 13:23:15', '2025-05-27 17:29:32'),
(58, 22, 'post', NULL, '264', '1721999634-_e28fa927-ddb0-46f2-90d1-81423a862aec.jpg', 5, 1, '1742556711', '2024-07-26 23:13:54', '2025-03-21 20:31:51'),
(62, 5, 'post', 'story_and_tale', '264', '1734435761-393bca70-767c-4343-9ff0-37e853da57f7.jpg', 2, 1, '1749771077', '2024-12-17 11:42:41', '2025-06-13 09:31:17'),
(63, NULL, 'post', NULL, '500', '', 5, NULL, NULL, '2025-06-04 19:23:30', '2025-06-04 19:23:30'),
(64, 126, 'post', NULL, '264', '1751093138-IMG-20250628-WA0014.jpg', 1, NULL, NULL, '2025-06-28 16:45:38', '2025-06-28 16:45:38');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
CREATE TABLE `coupons` (
  `coupon_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'percentage',
  `cost` int(20) NOT NULL,
  `had` int(20) NOT NULL,
  `group` varchar(255) DEFAULT NULL,
  `add` date DEFAULT NULL,
  `end` date DEFAULT NULL,
  `shoo` varchar(255) DEFAULT NULL,
  `instok` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`coupon_id`, `name`, `code`, `type`, `cost`, `had`, `group`, `add`, `end`, `shoo`, `instok`, `created_at`, `updated_at`) VALUES
(9, 'Najeh Barakat', 'NRB', 'percentage', 5, 1, NULL, '2024-11-03', '2030-01-01', NULL, '1', '2024-11-03 14:15:03', '2026-02-20 22:51:18'),
(10, 'Faris santarisi', 'FRS', 'percentage', 5, 1, NULL, '2024-11-03', '2030-11-03', NULL, '1', '2024-11-03 14:18:14', '2026-02-20 22:51:18'),
(11, 'Adeeb bakri', 'ADB', 'percentage', 10, 1, NULL, '2024-11-03', '2030-11-03', NULL, '1', '2024-11-03 14:20:42', '2026-02-20 22:51:17'),
(12, 'Belal bushnaq', 'BLB', 'percentage', 5, 1, NULL, '2024-11-03', '2030-11-03', NULL, '1', '2024-11-03 14:22:20', '2026-02-20 22:51:16'),
(13, 'Basel bushnaq', 'BSL', 'percentage', 5, 1, NULL, '2024-11-03', '2030-11-03', NULL, '1', '2024-11-03 14:24:29', '2026-02-20 22:52:04'),
(14, 'Karam bushnaq', 'KRM', 'percentage', 5, 1, NULL, '2024-11-03', '2030-11-03', NULL, '1', '2024-11-03 14:30:07', '2026-02-20 22:51:15'),
(15, 'Zaid mrish', 'ZDM', 'percentage', 5, 1, NULL, '2024-11-03', '2030-11-03', '1', '1', '2024-11-03 14:31:46', '2026-02-21 00:27:00'),
(16, 'k20', 'k20', 'percentage', 60, 500, NULL, '2026-01-01', '2027-01-01', '1', NULL, '2026-02-20 22:00:21', '2026-02-24 04:06:21');

-- --------------------------------------------------------

--
-- Table structure for table `currencies`
--

DROP TABLE IF EXISTS `currencies`;
CREATE TABLE `currencies` (
  `currencie_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `cost` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `currencies`
--

INSERT INTO `currencies` (`currencie_id`, `name`, `cost`, `logo`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'USD', '1', 'USD', 1, '2024-07-17 21:17:21', '2025-11-07 20:32:30'),
(14, 'JOD', '1.411', 'JOD', 1, '2024-08-14 22:58:38', '2025-11-01 14:36:47'),
(15, 'AED', '0.2723', 'AED', 1, '2024-08-14 23:59:08', '2025-11-09 00:24:44'),
(17, 'PS', '0.2702', 'PS', 1, '2024-08-15 00:03:39', '2025-11-14 08:48:25'),
(22, 'EGP', '0.02050', 'EGP', 1, '2024-08-15 00:15:05', '2025-11-15 05:02:19'),
(23, 'SAR', '0.2665', 'SAR', 1, '2024-08-15 18:56:38', '2025-10-29 22:22:59'),
(26, 'MAD', '0.1027', 'MAD', 1, '2024-08-15 19:03:23', '2025-11-10 04:50:22'),
(27, 'LYD', '0.20945608', 'LYD', 1, '2024-08-15 19:05:07', '2025-10-08 18:58:42'),
(28, 'QAR', '0.2742', 'QAR', 1, '2024-08-15 19:06:25', '2025-11-07 12:29:16'),
(29, 'OMR', '2.597', 'OMR', 1, '2024-08-15 19:07:12', '2025-11-10 08:41:46');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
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
-- Table structure for table `homes`
--

DROP TABLE IF EXISTS `homes`;
CREATE TABLE `homes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `language_id` varchar(20) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `describe` text DEFAULT NULL,
  `kyword` longtext DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `adress` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `pinterest` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `googleplay` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `updated` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `homes`
--

INSERT INTO `homes` (`id`, `language_id`, `title`, `describe`, `kyword`, `phone`, `email`, `adress`, `facebook`, `instagram`, `twitter`, `linkedin`, `pinterest`, `youtube`, `googleplay`, `img`, `updated`, `created_at`, `updated_at`) VALUES
(1, '1', 'wolf station', 'موقع wolf station هو اول موقع اردني  مختص ببيع المنتجات الرقمية بجوده عاليه و اسعار منافسه وضمان على كل منتج ويضم فريق عمل من المتخصصين و فريق دعم فني على مدار الساعه', 'wolf station , موقع بيع ستور , موقع اردني , الاردن , موقع الكتروني ,ولف ستيشن', '962796650208', 'wolfstation.store@gmail.com', 'الاردن', NULL, 'https://www.instagram.com/wolfstation_store/', NULL, NULL, NULL, NULL, NULL, '1742427158-تصميم بدون عنوان (3)-Photoroom.png', '1761905611', '2024-03-18 22:30:24', '2025-11-05 23:08:45'),
(6, '2', 'Eum dolore dolor qui', 'Corporis sint disti', 'Aspernatur ullamco a', '+1 (882) 895-8449', 'qezy@mailinator.com', 'Laboriosam nobis op', 'https://www.hirot.org.uk', 'https://www.fajehej.org.uk', 'https://www.ruhirefykijico.us', 'https://www.nakykaxykicof.org', 'https://www.vujowoxatiwo.ca', 'https://www.qyfini.org', 'https://www.duwosysobo.me', '1765286951_1742427158-تصميم بدون عنوان (3)-Photoroom.png', NULL, '2025-12-09 11:29:11', '2025-12-09 11:29:11');

-- --------------------------------------------------------

--
-- Table structure for table `imgposts`
--

DROP TABLE IF EXISTS `imgposts`;
CREATE TABLE `imgposts` (
  `imgpost_id` bigint(20) UNSIGNED NOT NULL,
  `post_id` int(20) UNSIGNED DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `shoo` varchar(255) DEFAULT NULL,
  `instok` varchar(255) DEFAULT NULL,
  `updated` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `imgposts`
--

INSERT INTO `imgposts` (`imgpost_id`, `post_id`, `img`, `shoo`, `instok`, `updated`, `created_at`, `updated_at`) VALUES
(1, 410, '1732023046-Orange and Black Modern New Car Sale Instagram Post - 2024-11-06T125200.662.png', NULL, NULL, NULL, '2024-11-19 13:30:46', '2024-11-19 13:30:46'),
(2, 410, '1732023462-Orange and Black Modern New Car Sale Instagram Post - 2024-11-06T125001.817.webp', NULL, NULL, NULL, '2024-11-19 13:37:42', '2024-11-19 13:37:42'),
(3, 409, '1732023558-Orange and Black Modern New Car Sale Instagram Post - 2024-11-06T122740.548.webp', NULL, NULL, NULL, '2024-11-19 13:39:18', '2024-11-19 13:39:18'),
(4, 355, '1738915403-Screenshot 2025-02-01 161005 - Copy.png', NULL, NULL, NULL, '2025-02-07 17:03:23', '2025-02-07 17:03:23'),
(5, 355, '1738915409-Screenshot 2024-12-26 173234.png', NULL, NULL, NULL, '2025-02-07 17:03:29', '2025-02-07 17:03:29'),
(6, 415, '1753820651-Screenshot 2025-05-23 021743.png', NULL, NULL, NULL, '2025-07-30 06:24:11', '2025-07-30 06:24:11');

-- --------------------------------------------------------

--
-- Table structure for table `languages`
--

DROP TABLE IF EXISTS `languages`;
CREATE TABLE `languages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `ramz` varchar(20) DEFAULT NULL,
  `name_site` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `languages`
--

INSERT INTO `languages` (`id`, `name`, `ramz`, `name_site`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'عربية', 'Ar', 'ولف استيشن', 1, '2024-03-18 22:27:10', '2025-10-06 03:45:50'),
(2, 'English', 'En', 'walf station', 1, '2025-11-29 12:29:08', '2025-12-10 09:14:03');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

DROP TABLE IF EXISTS `likes`;
CREATE TABLE `likes` (
  `like_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `post_id` int(20) DEFAULT NULL,
  `post_con_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`like_id`, `user_id`, `post_id`, `post_con_id`, `created_at`, `updated_at`) VALUES
(116, 150, NULL, 258, '2025-12-21 01:41:55', '2025-12-21 01:41:55'),
(117, 150, NULL, 236, '2025-12-21 01:42:01', '2025-12-21 01:42:01'),
(118, 150, NULL, 246, '2025-12-21 23:28:01', '2025-12-21 23:28:01'),
(119, 150, NULL, 237, '2025-12-22 10:44:52', '2025-12-22 10:44:52'),
(124, 150, NULL, 248, '2025-12-31 12:49:08', '2025-12-31 12:49:08'),
(126, 150, NULL, 240, '2026-01-31 18:36:42', '2026-01-31 18:36:42'),
(127, 150, NULL, 255, '2026-01-31 18:38:00', '2026-01-31 18:38:00');

-- --------------------------------------------------------

--
-- Table structure for table `massages`
--

DROP TABLE IF EXISTS `massages`;
CREATE TABLE `massages` (
  `massage_id` bigint(20) UNSIGNED NOT NULL,
  `massage` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `is_show` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `massages`
--

INSERT INTO `massages` (`massage_id`, `massage`, `email`, `name`, `phone`, `is_show`, `created_at`, `updated_at`) VALUES
(1, 'hello', 'zuz@yahoo.com', 'ziad', '10904262172', 0, '2024-05-04 12:20:30', '2024-05-04 12:20:30'),
(2, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://www.domainsubmit.info/', 'info@domainsubmit.info', 'Search Engine Index', NULL, 0, '2024-05-15 16:44:48', '2024-05-15 16:44:48'),
(3, NULL, 'rosaria.tozier@gmail.com', 'Denis Berger', '1234567890', 0, '2024-05-15 18:54:46', '2024-05-15 18:54:46'),
(4, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://www.domainsubmit.pro', 'submissions@searchindex.site', 'Search Engine Index', '517922217', 0, '2024-05-29 23:17:51', '2024-05-29 23:17:51'),
(5, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://www.domainsubmit.pro', 'submissions@searchindex.site', 'Search Engine Index', '618431992', 0, '2024-06-05 22:54:07', '2024-06-05 22:54:07'),
(6, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://www.domainsubmit.pro', 'submissions@searchindex.site', 'Search Engine Index', '4556393', 0, '2024-06-12 21:30:11', '2024-06-12 21:30:11'),
(7, 'hello', 'bloch.alexandra@outlook.com', 'Alexandra Bloch', '249749630', 0, '2024-06-18 04:20:32', '2024-06-18 04:20:32'),
(8, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://www.domainsubmit1.pro/', 'submissions@searchindex.site', 'Search Engine Index', '464115262', 0, '2024-06-19 23:13:08', '2024-06-19 23:13:08'),
(9, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://www.domain-submit.info/', 'submissions@searchindex.site', 'Search Engine Index', '9178661747', 0, '2024-06-26 23:06:18', '2024-06-26 23:06:18'),
(10, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://searchregister.info/', 'submissions@searchindex.site', 'Search Engine Index', '697931621', 0, '2024-07-15 05:19:46', '2024-07-15 05:19:46'),
(11, 'Ever considered having your ad blasted to millions of contact forms? You\'re reading this message, so you know it works! Check out my site below for more info.\r\n\r\nhttp://v4rypg.contactformmarketing.xyz', 'noreplyhere@aol.com', 'Phil Stewart', '342-123-4456', 0, '2024-07-24 01:34:02', '2024-07-24 01:34:02'),
(12, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://searchregister.info/', 'kentish.angeles@googlemail.com', 'Search Engine Index', '4063848598', 0, '2024-07-25 23:43:52', '2024-07-25 23:43:52'),
(13, 'Ofedkwdkjwkjdkwjdkjw jdwidjwijdwfw fjdkqwasqfoewofjewof ojqwejfqwkdokjwofjewofjewoi wolf-station.com', 'yasen.krasen.13+92107@mail.ru', 'Thomaswinee', '89213914959', 0, '2024-07-29 03:14:29', '2024-07-29 03:14:29'),
(14, 'WINNER WINNER IPHONE 16 PRO MAX DINNER http://www.meilleurameublement.com/go.php?u=https%3A%2F%2Ftelegra.ph%2Fiphone-07-06-5%3F3526', 'barry.keenan@bigpond.com', 'Thomaspseus', '85879336164', 0, '2024-08-03 21:58:53', '2024-08-03 21:58:53'),
(15, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://searchregister.info/', 'beau.stanton53@msn.com', 'Search Engine Index', '2037416908', 0, '2024-08-05 01:04:26', '2024-08-05 01:04:26'),
(16, 'DON\'T HESITATE: WITHDRAW YOUR $77,000 TODAY – YOUR DREAMS AWAIT! https://script.google.com/macros/s/AKfycbyPg9MQxA1nTnH0SJJDS9ZQshxD8AMC7mbxanIMdEWV82zWwuMtX6zsvdLpExYdgbaU/exec', 'lisahorn48@yahoo.com', 'Thomaspseus', '82247338397', 0, '2024-08-05 09:56:50', '2024-08-05 09:56:50'),
(17, 'IMMEDIATE ATTENTION REQUIRED: CLAIM $50,000 http://xn--c1azcgcc.xn--c1ac3aaj1g.xn--p1ai/jump.php?target=https%3A%2F%2Ftelegra.ph%2Fxlerty-06-04%3F7316', 'wyatt_forrest03@icloud.com', 'Thomaspseus', '83661441761', 0, '2024-08-06 22:50:30', '2024-08-06 22:50:30'),
(18, 'YOUR $50,000 REWARD AWAITS: COLLECT NOW https://script.google.com/macros/s/AKfycbxVInCvzj-sjdEMWQRjrO9SO8q05dYzQYuEhkiQQPm2BSjdnXB3g0j7gsDOVUfoRkXBIg/exec', 'warren@blackriverfire.com', 'Lewishot', '81485888435', 0, '2024-08-07 19:28:40', '2024-08-07 19:28:40'),
(19, 'COLLECT YOUR $50,000 JACKPOT: ACT NOW https://m.sxnarod.com/away.php?url=https%3A%2F%2Ftelegra.ph%2Fxlerty-06-04%3F0890', 'eachnnxcv@mailxtr.eu', 'Marvinlom', '89584874255', 0, '2024-08-08 19:53:47', '2024-08-08 19:53:47'),
(20, 'Steps to Increase Your Passive Crypto Income Beyond $50,000 Weekly https://trustscam.com/goto/telegra.ph%2Fxlerty-06-04%3F7166', 'airyrojas@hotmail.com', 'Marvinlom', '85217412866', 0, '2024-08-09 04:45:13', '2024-08-09 04:45:13'),
(21, 'Act Now: Collect Your $50,000 Cash Prize http://images.pin-up-casino-official-fr.site.au/url?sa=t&url=https%3A%2F%2Ftelegra.ph%2Fxlerty-06-04%3F6404', 'joannearsenio1327@gmail.com', 'Marvinlom', '85548821965', 0, '2024-08-13 15:29:07', '2024-08-13 15:29:07'),
(22, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://searchregistry.net/', 'mariel.lentz4@gmail.com', 'Search Engine Index', '533507691', 0, '2024-08-15 00:26:02', '2024-08-15 00:26:02'),
(23, 'Claim Your $50,000 Winnings Before It\'s Late https://script.google.com/macros/s/AKfycbwlCPOWJfUvjNW1b6SDFK831-FDHNTzl3U0TKlHRNAKyHMqS5pX5MKQWYXbfa__fPpQ/exec', 'psekharkumar098@gmail.com', 'Marvinlom', '81755847841', 0, '2024-08-15 02:27:52', '2024-08-15 02:27:52'),
(24, 'Secure Your $50,000 Cash Prize Now https://script.google.com/macros/s/AKfycbzwq4hUqJing8cGia_WzXT_x-4v3W3ld60xIKMamNlFfN3encUIf6zF-aywsVgqCB0G/exec', 'klvndms@yahoo.com', 'Marvinlom', '89874786165', 0, '2024-08-16 03:13:55', '2024-08-16 03:13:55'),
(25, 'Urgent: Withdraw Funds—Balance at $50,000 https://script.google.com/macros/s/AKfycbwLUXVQp7dPtqepzFculh-e5hu76OYcP2RHIpls2x3kczNiMB6-64rUlTnkKe6hIlGY8A/exec', 'robinkherter@yahoo.ca', 'RamonEncab', '87937257539', 0, '2024-08-22 22:30:16', '2024-08-22 22:30:16'),
(26, 'Your Balance Is $50,000: Urgent Withdrawal Required https://script.google.com/macros/s/AKfycbwTNj2SD4ImKdfm5EQORP5630iDMQlBhG9beFl6ICLNYrZKSrDwdsMV2pGyDpDfJ3Xa/exec', 'ciolac.vasile@yahoo.com', 'RamonEncab', '83778551741', 0, '2024-08-24 06:33:22', '2024-08-24 06:33:22'),
(27, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://searchregistry.net/', 'ferry.melvina@yahoo.com', 'Search Engine Index', '267790730', 0, '2024-08-25 05:10:26', '2024-08-25 05:10:26'),
(28, 'Ever thought about having your ad blasted to millions of contact forms? You\'re reading this message, so you know it works! Check out my site below for more info.\r\n\r\nhttp://fmr4rw.contactblasting.xyz', 'noreplyhere@aol.com', 'Phil Stewart', '342-123-4456', 0, '2024-08-27 03:53:46', '2024-08-27 03:53:46'),
(29, 'ALERT: WITHDRAW FUNDS—BALANCE IS $115,000.79 https://script.google.com/macros/s/AKfycbyUp7uX-ZzeLddygEzE8gLw_fHKHQacaF5ifY_v03zwsXXEyOyo-amliDFsmMi18h5l/exec', 'theresaprice42@gmail.com', 'RamonEncab', '88615574277', 0, '2024-08-30 09:20:13', '2024-08-30 09:20:13'),
(30, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://searchregistry.net/', 'torsten.coode@yahoo.com', 'Search Engine Index', '98415094', 0, '2024-09-04 02:59:22', '2024-09-04 02:59:22'),
(31, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://searchregistry.net/', 'desmond.bivins@yahoo.com', 'Search Engine Index', '623768643', 0, '2024-09-14 02:40:58', '2024-09-14 02:40:58'),
(32, 'Hi, I wanted to know your price.', 'kayleighbpsteamship@gmail.com', 'Tedjef', '89955691325', 0, '2024-09-14 15:55:56', '2024-09-14 15:55:56'),
(33, 'Aloha, makemake wau eʻike i kāu kumukūʻai.', 'kayleighbpsteamship@gmail.com', 'Tedjef', '88938465969', 0, '2024-09-16 07:33:23', '2024-09-16 07:33:23'),
(34, 'I can send your ad to 2 million contact forms every single day for just $499/month! Check out: http://v2detw.contactuspagemarketing.xyz', 'noreplyhere@aol.com', 'Phil Stewart', '342-123-4456', 0, '2024-09-22 03:23:55', '2024-09-22 03:23:55'),
(35, 'Szia, meg akartam tudni az árát.', 'kayleighbpsteamship@gmail.com', 'Davidjef', '87827793234', 0, '2024-09-22 11:46:56', '2024-09-22 11:46:56'),
(36, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://searchregistry.net/', 'lan.ironside@msn.com', 'Search Engine Index', '7884635883', 0, '2024-09-24 03:08:59', '2024-09-24 03:08:59'),
(37, 'Sveiki, aš norėjau sužinoti jūsų kainą.', 'kayleighbpsteamship@gmail.com', 'Tedjef', '89233753175', 0, '2024-09-27 22:08:27', '2024-09-27 22:08:27'),
(38, 'Здравейте, исках да знам цената ви.', 'kayleighbpsteamship@gmail.com', 'Tedjef', '87942113258', 0, '2024-09-29 19:28:20', '2024-09-29 19:28:20'),
(39, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://searchregistry.net/', 'garland.lott82@gmail.com', 'Search Engine Index', '281814237', 0, '2024-10-02 01:44:10', '2024-10-02 01:44:10'),
(40, 'Your video is getting thousands of views but it\'s not making you any money. I know exactly why that\'s happening. Email me here and I\'ll show you why: gamifyvideo@gmail.com \r\n\r\nps. your video needs to have at least 5k views for me to help you', 'crommelin.rodger@gmail.com', 'Rodger Crommelin', '675712849', 0, '2024-10-02 05:41:53', '2024-10-02 05:41:53'),
(41, 'Want to capture the attention of millions without overspending?\r\n Get Info http://lmn6xu.resultswithformblasting.xyz', 'noreplyhere@aol.com', 'Phil Stewart', '342-123-4456', 0, '2024-10-04 02:48:31', '2024-10-04 02:48:31'),
(42, 'Salut, ech wollt Äre Präis wëssen.', 'yjdisantoyjdissemin@gmail.com', 'Masonjef', '87578732643', 0, '2024-10-05 16:38:29', '2024-10-05 16:38:29'),
(43, 'Ola, quería saber o seu prezo.', 'agavapicod390@gmail.com', 'Masonjef', '84474131456', 0, '2024-10-08 12:50:20', '2024-10-08 12:50:20'),
(44, 'Are you still looking at getting your website done/ completed? Contact e.solus@gmail.com\r\n\r\nStruggling to rank on Google? Our SEO experts can help. Contact es.olus@gmail.com', 'coungeau.kristen@gmail.com', 'Kristen Coungeau', '09471 56 43 02', 0, '2024-10-09 06:36:03', '2024-10-09 06:36:03'),
(45, 'Looking to get millions of people to comment on your video affordably?\r\n Check out: http://ls1ejs.resultswithcontactforms.my', 'noreplyhere@aol.com', 'Phil Stewart', '342-123-4456', 0, '2024-10-09 11:20:03', '2024-10-09 11:20:03'),
(46, 'Need a way to get millions of people to read your ad on a budget? For Details: http://kcfk9u.formblasting.click', 'inman.collette@msn.com', 'Collette Inman', '622653293', 0, '2024-10-10 08:23:53', '2024-10-10 08:23:53'),
(47, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.net/', 'dario.leone@hotmail.com', 'Search Engine Index', '3168611766', 0, '2024-10-14 02:22:21', '2024-10-14 02:22:21'),
(48, 'Hi, მინდოდა ვიცოდე თქვენი ფასი.', 'axobajigufo34@gmail.com', 'Tedjef', '81832348615', 0, '2024-10-14 15:14:17', '2024-10-14 15:14:17'),
(49, 'Dia duit, theastaigh uaim do phraghas a fháil.', 'axobajigufo34@gmail.com', 'Tedjef', '89176431114', 0, '2024-10-15 10:15:19', '2024-10-15 10:15:19'),
(50, 'Are you planning a development project? How does funding for less than 2% sound? Send me an email for more info:  jpark9000z@gmail.com\r\nThanks\r\nJoseph', 'roach.benedict@gmail.com', 'Benedict Roach', '444416064', 0, '2024-10-16 12:53:28', '2024-10-16 12:53:28'),
(51, 'Hi, roeddwn i eisiau gwybod eich pris.', 'ibucezevuda439@gmail.com', 'Davidjef', '82316627141', 0, '2024-10-16 18:58:22', '2024-10-16 18:58:22'),
(52, 'Прывітанне, я хацеў даведацца Ваш прайс.', 'ibucezevuda439@gmail.com', 'Davidjef', '89754899516', 0, '2024-10-17 00:10:45', '2024-10-17 00:10:45'),
(53, NULL, 'ecopelandzv487@gmail.com', 'SKddGjxOAFzAfx', '9345618988', 0, '2024-10-19 20:07:59', '2024-10-19 20:07:59'),
(54, NULL, 'ecopelandzv487@gmail.com', 'SKddGjxOAFzAfx', '9345618988', 0, '2024-10-19 20:08:01', '2024-10-19 20:08:01'),
(55, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.org/', 'russell.southard@googlemail.com', 'Search Engine Index', '374239514', 0, '2024-10-23 01:45:44', '2024-10-23 01:45:44'),
(56, NULL, 'konnoweis787@gmail.com', 'EANvKWwJ', '2513884007', 0, '2024-10-23 23:48:47', '2024-10-23 23:48:47'),
(57, NULL, 'konnoweis787@gmail.com', 'EANvKWwJ', '2513884007', 0, '2024-10-23 23:48:49', '2024-10-23 23:48:49'),
(58, NULL, 'richardsonchendleri2000@gmail.com', 'UviQUQwbIfMr', '6961714275', 0, '2024-10-27 11:43:40', '2024-10-27 11:43:40'),
(59, NULL, 'richardsonchendleri2000@gmail.com', 'UviQUQwbIfMr', '6961714275', 0, '2024-10-27 11:43:43', '2024-10-27 11:43:43'),
(60, 'Ողջույն, ես ուզում էի իմանալ ձեր գինը.', 'somasesokiyo31@gmail.com', 'Masonjef', '87644548434', 0, '2024-10-28 17:00:31', '2024-10-28 17:00:31'),
(61, 'Ողջույն, ես ուզում էի իմանալ ձեր գինը.', 'duqotayowud23@gmail.com', 'Masonjef', '85313299151', 0, '2024-10-29 23:55:21', '2024-10-29 23:55:21'),
(62, 'Hi, roeddwn i eisiau gwybod eich pris.', 'yawiviseya67@gmail.com', 'Masonjef', '83975718458', 0, '2024-10-30 17:24:12', '2024-10-30 17:24:12'),
(63, 'Γεια σου, ήθελα να μάθω την τιμή σας.', 'axobajigufo34@gmail.com', 'Tedjef', '86443933989', 0, '2024-10-30 19:05:53', '2024-10-30 19:05:53'),
(64, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.net', 'julissa.saenger@gmail.com', 'Search Engine Index', '249479634', 0, '2024-11-02 01:37:54', '2024-11-02 01:37:54'),
(65, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.info/', 'submissions@searchindex.site', 'Search Engine Index', '7020287799', 0, '2024-11-02 09:02:34', '2024-11-02 09:02:34'),
(66, 'Hola, volia saber el seu preu.', 'axobajigufo34@gmail.com', 'Tedjef', '81397868964', 0, '2024-11-03 01:59:46', '2024-11-03 01:59:46'),
(67, NULL, 'orwingmedi@yahoo.com', 'DAUFCbjZyKdbhq', '2705883981', 0, '2024-11-07 05:05:04', '2024-11-07 05:05:04'),
(68, NULL, 'orwingmedi@yahoo.com', 'DAUFCbjZyKdbhq', '2705883981', 0, '2024-11-07 05:05:08', '2024-11-07 05:05:08'),
(69, NULL, 'ksamanhunpbylx@yahoo.com', 'utoyslelL', '2926599800', 0, '2024-11-08 17:03:30', '2024-11-08 17:03:30'),
(70, 'Ojwdjiowkdeofjeij ifsfhoewdfeifhweui hieojkaskdfwjfghewejif eiwhfufdawdijwehfuihewguih jeifjeweijeruigherug wolf-station.com', 'yasen.krasen.13+98759@mail.ru', 'Jamescrync', '89562137688', 0, '2024-11-09 05:37:07', '2024-11-09 05:37:07'),
(71, NULL, 'kerbarro@gmail.com', 'dDwVyaCxsyYfvKv', '3320189832', 0, '2024-11-09 15:14:22', '2024-11-09 15:14:22'),
(72, NULL, 'kerbarro@gmail.com', 'dDwVyaCxsyYfvKv', '3320189832', 0, '2024-11-09 15:14:25', '2024-11-09 15:14:25'),
(73, 'Здравейте, исках да знам цената ви.', 'ebojajuje04@gmail.com', 'Masonjef', '86268878877', 0, '2024-11-10 00:16:18', '2024-11-10 00:16:18'),
(74, NULL, 'pershousne2956@gmail.com', 'eRElbVQu', '9012450237', 0, '2024-11-10 08:58:08', '2024-11-10 08:58:08'),
(75, NULL, 'pershousne2956@gmail.com', 'eRElbVQu', '9012450237', 0, '2024-11-10 08:58:13', '2024-11-10 08:58:13'),
(76, NULL, 'oksto4brwvxs1@yahoo.com', 'KVXzqMYErGdbRH', '3389955481', 0, '2024-11-11 02:25:32', '2024-11-11 02:25:32'),
(77, NULL, 'oksto4brwvxs1@yahoo.com', 'KVXzqMYErGdbRH', '3389955481', 0, '2024-11-11 02:25:36', '2024-11-11 02:25:36'),
(78, NULL, 'monadavilap8544@gmail.com', 'jTqpuOAlUXlIiDN', '6192997541', 0, '2024-11-11 20:10:10', '2024-11-11 20:10:10'),
(79, NULL, 'monadavilap8544@gmail.com', 'jTqpuOAlUXlIiDN', '6192997541', 0, '2024-11-11 20:10:15', '2024-11-11 20:10:15'),
(80, 'Xin chào, tôi muốn biết giá của bạn.', 'ibucezevuda439@gmail.com', 'Harryjef', '84997861738', 0, '2024-11-12 01:28:46', '2024-11-12 01:28:46'),
(81, NULL, 'enabxvixjk@yahoo.com', 'VMDiFKOIAVX', '4846663813', 0, '2024-11-12 14:57:36', '2024-11-12 14:57:36'),
(82, NULL, 'enabxvixjk@yahoo.com', 'VMDiFKOIAVX', '4846663813', 0, '2024-11-12 14:57:46', '2024-11-12 14:57:46'),
(83, NULL, 'djyliannhawkinsot391@gmail.com', 'BUQHavZG', '6003287425', 0, '2024-11-12 15:13:24', '2024-11-12 15:13:24'),
(84, NULL, 'djyliannhawkinsot391@gmail.com', 'BUQHavZG', '6003287425', 0, '2024-11-12 15:13:27', '2024-11-12 15:13:27'),
(85, 'Thank you for registering - it was incredible and pleasant all the best http://yandex.ru ladonna  cucumber', 'xrum010@24red.ru', 'Thank you for registering - it was incredible and pleasant all the best cucumber  ladonna 427181', '83266728243', 0, '2024-11-13 11:36:41', '2024-11-13 11:36:41'),
(86, NULL, 'ouvgiebx7kzfjd@yahoo.com', 'BfOdxfbjTwl', '5889282028', 0, '2024-11-13 13:47:16', '2024-11-13 13:47:16'),
(87, NULL, 'ouvgiebx7kzfjd@yahoo.com', 'BfOdxfbjTwl', '5889282028', 0, '2024-11-13 13:47:20', '2024-11-13 13:47:20'),
(88, NULL, 'teransp823@gmail.com', 'sWCGTgVKTT', '7751516303', 0, '2024-11-14 11:31:39', '2024-11-14 11:31:39'),
(89, NULL, 'teransp823@gmail.com', 'sWCGTgVKTT', '7751516303', 0, '2024-11-14 11:31:42', '2024-11-14 11:31:42'),
(90, 'Hej, jeg ønskede at kende din pris.', 'somasesokiyo31@gmail.com', 'Johnjef', '89886735773', 0, '2024-11-15 13:26:36', '2024-11-15 13:26:36'),
(91, NULL, 'leonklaide52@gmail.com', 'NlEBBUBSmIy', '2141560842', 0, '2024-11-16 06:01:04', '2024-11-16 06:01:04'),
(92, NULL, 'leonklaide52@gmail.com', 'NlEBBUBSmIy', '2141560842', 0, '2024-11-16 06:01:08', '2024-11-16 06:01:08'),
(93, 'Immediate Action: Withdraw Now—$167,649.19 Left https://script.google.com/macros/s/AKfycby0xfvRYBiNZ_ibvdQYq7dWyiJnUAiR6jUvPK3k9bdNv5AhiWf5HqUTwTnNjMz_Cng8/exec', 'mcalabresi2503@gmail.com', 'JamesFip', '87538888747', 0, '2024-11-17 00:26:54', '2024-11-17 00:26:54'),
(94, 'Immediate Action: Withdraw Now—$167,649.19 Left https://script.google.com/macros/s/AKfycby0xfvRYBiNZ_ibvdQYq7dWyiJnUAiR6jUvPK3k9bdNv5AhiWf5HqUTwTnNjMz_Cng8/exec', 'mcalabresi2503@gmail.com', 'JamesFip', '88922524268', 0, '2024-11-17 00:26:55', '2024-11-17 00:26:55'),
(95, 'Immediate Action: Withdraw Now—$167,649.19 Left https://script.google.com/macros/s/AKfycby0xfvRYBiNZ_ibvdQYq7dWyiJnUAiR6jUvPK3k9bdNv5AhiWf5HqUTwTnNjMz_Cng8/exec', 'mcalabresi2503@gmail.com', 'JamesFip', '86243484661', 0, '2024-11-17 00:26:56', '2024-11-17 00:26:56'),
(96, 'Immediate Action: Withdraw Now—$167,649.19 Left https://script.google.com/macros/s/AKfycby0xfvRYBiNZ_ibvdQYq7dWyiJnUAiR6jUvPK3k9bdNv5AhiWf5HqUTwTnNjMz_Cng8/exec', 'mcalabresi2503@gmail.com', 'JamesFip', '87291675254', 0, '2024-11-17 00:26:57', '2024-11-17 00:26:57'),
(97, 'Immediate Action: Withdraw Now—$167,649.19 Left https://script.google.com/macros/s/AKfycby0xfvRYBiNZ_ibvdQYq7dWyiJnUAiR6jUvPK3k9bdNv5AhiWf5HqUTwTnNjMz_Cng8/exec', 'mcalabresi2503@gmail.com', 'JamesFip', '88339139289', 0, '2024-11-17 00:26:58', '2024-11-17 00:26:58'),
(98, NULL, 'payneelsdonay@gmail.com', 'haVNJClZTHJz', '5160961823', 0, '2024-11-17 02:21:41', '2024-11-17 02:21:41'),
(99, NULL, 'payneelsdonay@gmail.com', 'haVNJClZTHJz', '5160961823', 0, '2024-11-17 02:21:44', '2024-11-17 02:21:44'),
(100, NULL, 'ghq0qlpnr@yahoo.com', 'NKuNefnWMKg', '9568561904', 0, '2024-11-18 09:34:51', '2024-11-18 09:34:51'),
(101, 'Sveiki, es gribēju zināt savu cenu.', 'axobajigufo34@gmail.com', 'Tedjef', '83239421876', 0, '2024-11-18 22:08:32', '2024-11-18 22:08:32'),
(102, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.net', 'tracee.morgans@hotmail.com', 'Search Engine Index', NULL, 0, '2024-11-19 05:26:35', '2024-11-19 05:26:35'),
(103, 'Hi there,\r\n\r\nThere’s a little-known trick that could make Google your best friend in just minutes. \r\n\r\nIf you’ve ever wanted more free traffic for your offers, this might be what you’re looking for https://marketingeee.com', 'daganoy172@faxico.com', 'Carmela Burdge', '267059958', 0, '2025-02-05 22:55:01', '2025-02-05 22:55:01'),
(104, 'Your account has been dormant for 364 days. To stop deletion and retrieve your funds, please access your account and request a withdrawal within 24 hours. For help, connect with us on our Telegram group: https://tinyurl.com/26slh5wf', 'ftv6hssc@gmail.com', 'Arrastsota', '86355757516', 0, '2025-02-05 22:56:09', '2025-02-05 22:56:09'),
(105, NULL, 'dpxhhixglxxykeew@yahoo.com', 'aWdceLWFn', '9863160633', 0, '2025-02-06 04:04:50', '2025-02-06 04:04:50'),
(106, NULL, 'dpxhhixglxxykeew@yahoo.com', 'aWdceLWFn', '9863160633', 0, '2025-02-06 04:04:54', '2025-02-06 04:04:54'),
(107, 'Dia duit, theastaigh uaim do phraghas a fháil.', 'anepivepaz038@gmail.com', 'Johnjef', '86773854757', 0, '2025-02-06 17:48:23', '2025-02-06 17:48:23'),
(108, 'Hi, roeddwn i eisiau gwybod eich pris.', 'ibucezevuda439@gmail.com', 'Georgejef', '81797263654', 0, '2025-02-06 19:26:17', '2025-02-06 19:26:17'),
(109, 'Your account has been inactive for 364 days. To avoid deletion and retrieve your balance, please sign in and request a withdrawal within 24 hours. For support, connect with us on our Telegram group: https://tinyurl.com/29n3zld5', 'szhybzg1@icloud.com', 'Arrastsota', '82143766769', 0, '2025-02-07 01:14:47', '2025-02-07 01:14:47'),
(110, 'Need working capital? Check what you qualify for instantly—no credit check, \r\n\r\nno documents, no sales calls. It’s free and fully automated. \r\n\r\nTry now: reachoutcapital.com/approval', 'mark@reachoutcapital.com', 'Mark Rogers', '725-696-1589', 0, '2025-02-07 04:42:34', '2025-02-07 04:42:34'),
(111, NULL, 'crescentai64oracle21ay@gmail.com', 'gADWuhGHpv', '6705474706', 0, '2025-02-07 04:55:21', '2025-02-07 04:55:21'),
(112, NULL, 'crescentai64oracle21ay@gmail.com', 'gADWuhGHpv', '6705474706', 0, '2025-02-07 04:55:25', '2025-02-07 04:55:25'),
(113, NULL, 'fablee83pinnacleuo@gmail.com', 'cgStLghhUla', '3385429095', 0, '2025-02-08 11:12:42', '2025-02-08 11:12:42'),
(114, NULL, 'fablee83pinnacleuo@gmail.com', 'cgStLghhUla', '3385429095', 0, '2025-02-08 11:12:45', '2025-02-08 11:12:45'),
(115, 'Szia, meg akartam tudni az árát.', 'ixutikob077@gmail.com', 'Robertjef', '88829926974', 0, '2025-02-09 16:51:51', '2025-02-09 16:51:51'),
(116, NULL, 'mementooi78oracleoy@gmail.com', 'JbVBnaOeLwka', '3576389614', 0, '2025-02-09 23:57:14', '2025-02-09 23:57:14'),
(117, NULL, 'mementooi78oracleoy@gmail.com', 'JbVBnaOeLwka', '3576389614', 0, '2025-02-09 23:57:25', '2025-02-09 23:57:25'),
(118, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.net', 'ontiveros.wilfred63@gmail.com', 'Search Engine Index', '7913732570', 0, '2025-02-10 05:58:55', '2025-02-10 05:58:55'),
(119, 'Ողջույն, ես ուզում էի իմանալ ձեր գինը.', 'anepivepaz038@gmail.com', 'Johnjef', '89321666788', 0, '2025-02-11 10:55:19', '2025-02-11 10:55:19'),
(120, NULL, 'iaborealiaumbra69ay@gmail.com', 'GciLVOqqKbwk', '7734916512', 0, '2025-02-11 14:39:55', '2025-02-11 14:39:55'),
(121, 'Zdravo, htio sam znati vašu cijenu.', 'ibucezevuda439@gmail.com', 'Georgejef', '88152285894', 0, '2025-02-12 17:55:18', '2025-02-12 17:55:18'),
(122, 'NjH axcaBDW ruAxqj', 'fdhjzuei@do-not-respond.me', 'TestUser', '25', 0, '2025-02-13 11:08:19', '2025-02-13 11:08:19'),
(123, NULL, 'btimivommopt@yahoo.com', 'XdwIrtKma', '6200365619', 0, '2025-02-14 00:51:48', '2025-02-14 00:51:48'),
(124, NULL, 'btimivommopt@yahoo.com', 'XdwIrtKma', '6200365619', 0, '2025-02-14 00:51:56', '2025-02-14 00:51:56'),
(125, NULL, 'qnoiygaj2bnejb@yahoo.com', 'InIgYxMATUmY', '6799263536', 0, '2025-02-15 04:39:34', '2025-02-15 04:39:34'),
(126, NULL, 'qnoiygaj2bnejb@yahoo.com', 'InIgYxMATUmY', '6799263536', 0, '2025-02-15 04:39:40', '2025-02-15 04:39:40'),
(127, 'Kaixo, zure prezioa jakin nahi nuen.', 'ibucezevuda439@gmail.com', 'Tedjef', '87226777755', 0, '2025-02-15 08:41:31', '2025-02-15 08:41:31'),
(128, NULL, 'djakiariasl@gmail.com', 'EZzQphEU', '7208487877', 0, '2025-02-15 22:15:12', '2025-02-15 22:15:12'),
(129, NULL, 'djakiariasl@gmail.com', 'EZzQphEU', '7208487877', 0, '2025-02-15 22:15:18', '2025-02-15 22:15:18'),
(130, NULL, 'cmidmm85@gmail.com', 'QdmAkMBP', '6876332416', 0, '2025-02-16 14:11:33', '2025-02-16 14:11:33'),
(131, NULL, 'cmidmm85@gmail.com', 'QdmAkMBP', '6876332416', 0, '2025-02-16 14:11:38', '2025-02-16 14:11:38'),
(132, NULL, 'edisoaguhi26@gmail.com', 'BfZlqnHJ', '4701127944', 0, '2025-02-17 06:41:23', '2025-02-17 06:41:23'),
(133, NULL, 'edisoaguhi26@gmail.com', 'BfZlqnHJ', '4701127944', 0, '2025-02-17 06:41:28', '2025-02-17 06:41:28'),
(134, NULL, 'sancdebro1@gmail.com', 'yGanHnyjoWZNv', '7963262262', 0, '2025-02-18 01:46:47', '2025-02-18 01:46:47'),
(135, NULL, 'sancdebro1@gmail.com', 'yGanHnyjoWZNv', '7963262262', 0, '2025-02-18 01:46:52', '2025-02-18 01:46:52'),
(136, 'Sveiki, aš norėjau sužinoti jūsų kainą.', 'yawiviseya67@gmail.com', 'Johnjef', '88678548417', 0, '2025-02-19 10:47:47', '2025-02-19 10:47:47'),
(137, NULL, 'gofotekep08@gmail.com', 'zJAGYnyMggAjVda', '7799421723', 0, '2025-02-19 14:32:48', '2025-02-19 14:32:48'),
(138, NULL, 'gofotekep08@gmail.com', 'zJAGYnyMggAjVda', '7799421723', 0, '2025-02-19 14:32:57', '2025-02-19 14:32:57'),
(139, 'Kaixo, zure prezioa jakin nahi nuen.', 'ocopesuq299@gmail.com', 'Tedjef', '86818324132', 0, '2025-02-19 19:41:52', '2025-02-19 19:41:52'),
(140, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.net', 'herbert.ham99@outlook.com', 'Search Engine Index', NULL, 0, '2025-02-20 03:21:06', '2025-02-20 03:21:06'),
(141, 'Hola, quería saber tu precio..', 'aferinohis056@gmail.com', 'Robertjef', '85226557691', 0, '2025-02-21 08:33:20', '2025-02-21 08:33:20'),
(142, NULL, 'filandrgayi47@gmail.com', 'lMempmiUDdlCZsg', '5383601934', 0, '2025-02-21 15:37:39', '2025-02-21 15:37:39'),
(143, NULL, 'filandrgayi47@gmail.com', 'lMempmiUDdlCZsg', '5383601934', 0, '2025-02-21 15:37:44', '2025-02-21 15:37:44'),
(144, NULL, 'fitzpatrickmadizin@gmail.com', 'sPpshWXPcRIFL', '5550929336', 0, '2025-02-23 14:26:39', '2025-02-23 14:26:39'),
(145, NULL, 'fitzpatrickmadizin@gmail.com', 'sPpshWXPcRIFL', '5550929336', 0, '2025-02-23 14:26:43', '2025-02-23 14:26:43'),
(146, NULL, 'onplqhji34glqvqr@yahoo.com', 'ucRhPvMINm', '2291781107', 0, '2025-02-24 10:59:11', '2025-02-24 10:59:11'),
(147, NULL, 'onplqhji34glqvqr@yahoo.com', 'ucRhPvMINm', '2291781107', 0, '2025-02-24 10:59:15', '2025-02-24 10:59:15'),
(148, 'Sawubona, bengifuna ukwazi intengo yakho.', 'yawiviseya67@gmail.com', 'Johnjef', '88157573517', 0, '2025-02-25 05:51:46', '2025-02-25 05:51:46'),
(149, NULL, 'favatellabouard@yahoo.com', 'rChjoNAhnOv', '2222066080', 0, '2025-02-25 08:32:12', '2025-02-25 08:32:12'),
(150, NULL, 'favatellabouard@yahoo.com', 'rChjoNAhnOv', '2222066080', 0, '2025-02-25 08:32:16', '2025-02-25 08:32:16'),
(151, NULL, 'oyobsidianuy81legacy@gmail.com', 'KaDdlRlfJtRKD', '6874143214', 0, '2025-02-26 12:19:51', '2025-02-26 12:19:51'),
(152, NULL, 'oyobsidianuy81legacy@gmail.com', 'KaDdlRlfJtRKD', '6874143214', 0, '2025-02-26 12:19:57', '2025-02-26 12:19:57'),
(153, NULL, 'aobsidianhorizon57eo@gmail.com', 'RVEcvwOJnUOO', '9053728260', 0, '2025-02-27 06:50:13', '2025-02-27 06:50:13'),
(154, NULL, 'aobsidianhorizon57eo@gmail.com', 'RVEcvwOJnUOO', '9053728260', 0, '2025-02-27 06:50:22', '2025-02-27 06:50:22'),
(155, 'Hi, roeddwn i eisiau gwybod eich pris.', 'ocopesuq299@gmail.com', 'Georgejef', '87473571477', 0, '2025-02-27 10:13:07', '2025-02-27 10:13:07'),
(156, 'Ola, quería saber o seu prezo.', 'ocopesuq299@gmail.com', 'Tedjef', '81884588298', 0, '2025-02-28 01:22:01', '2025-02-28 01:22:01'),
(157, NULL, 'acevedobenediktj34@gmail.com', 'vgojwIEGDBrcy', '8252095589', 0, '2025-02-28 06:48:25', '2025-02-28 06:48:25'),
(158, NULL, 'acevedobenediktj34@gmail.com', 'vgojwIEGDBrcy', '8252095589', 0, '2025-02-28 06:48:28', '2025-02-28 06:48:28'),
(159, NULL, 'glubtvgywu@yahoo.com', 'zXqJqaxrTlaQSA', '4877865089', 0, '2025-03-01 18:34:27', '2025-03-01 18:34:27'),
(160, NULL, 'glubtvgywu@yahoo.com', 'zXqJqaxrTlaQSA', '4877865089', 0, '2025-03-01 18:34:35', '2025-03-01 18:34:35'),
(161, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.net', 'cortes.elida@gmail.com', 'Search Engine Index', '227499716', 0, '2025-03-02 07:15:29', '2025-03-02 07:15:29'),
(162, NULL, 'kellyadriank54@gmail.com', 'puabVsvuTcGh', '3723218406', 0, '2025-03-02 15:05:22', '2025-03-02 15:05:22'),
(163, NULL, 'kellyadriank54@gmail.com', 'puabVsvuTcGh', '3723218406', 0, '2025-03-02 15:05:26', '2025-03-02 15:05:26'),
(164, NULL, 'cabvenj@gmail.com', 'zqDlrmAVUrYIcpd', '3081564366', 0, '2025-03-03 05:57:11', '2025-03-03 05:57:11'),
(165, NULL, 'cabvenj@gmail.com', 'zqDlrmAVUrYIcpd', '3081564366', 0, '2025-03-03 05:57:15', '2025-03-03 05:57:15'),
(166, 'হাই, আমি আপনার মূল্য জানতে চেয়েছিলাম.', 'aferinohis056@gmail.com', 'Robertjef', '87258739433', 0, '2025-03-03 07:20:57', '2025-03-03 07:20:57'),
(167, 'pebb66', 'pazapz@mailbox.in.ua', 'pazapz@mailbox.in.ua', '* * * Win Free Cash Instantly: https://aftekmotors.com/uploads/3u7h0b.php?1ygw2 * * * hs=fef6ac9a335b95a21cb0139f99c010e7*', 0, '2025-03-04 20:17:28', '2025-03-04 20:17:28'),
(168, 'ahwjs4', 'pazapz@mailbox.in.ua', 'pazapz@mailbox.in.ua', '* * * <a href=\"https://aftekmotors.com/uploads/3u7h0b.php?1ygw2\">Snag Your Free Gift</a> * * * hs=fef6ac9a335b95a21cb0139f99c010e7*', 0, '2025-03-04 20:17:34', '2025-03-04 20:17:34'),
(169, NULL, 'cmarlinrb@gmail.com', 'sCpLmiYfazfjWY', '6688198591', 0, '2025-03-05 00:54:38', '2025-03-05 00:54:38'),
(170, NULL, 'cmarlinrb@gmail.com', 'sCpLmiYfazfjWY', '6688198591', 0, '2025-03-05 00:54:42', '2025-03-05 00:54:42'),
(171, 'Sawubona, bengifuna ukwazi intengo yakho.', 'yawiviseya67@gmail.com', 'Johnjef', '89714935426', 0, '2025-03-05 16:47:59', '2025-03-05 16:47:59'),
(172, NULL, 'fonzilt51@gmail.com', 'FNFUYGSkdodpPP', '6041078447', 0, '2025-03-06 05:07:52', '2025-03-06 05:07:52'),
(173, NULL, 'fonzilt51@gmail.com', 'FNFUYGSkdodpPP', '6041078447', 0, '2025-03-06 05:08:05', '2025-03-06 05:08:05'),
(174, 'Hi, ego volo scire vestri pretium.', 'ocopesuq299@gmail.com', 'Tedjef', '81459367534', 0, '2025-03-07 14:54:50', '2025-03-07 14:54:50'),
(175, NULL, 'djadincje@gmail.com', 'bLhjzgkm', '3361011510', 0, '2025-03-08 13:03:28', '2025-03-08 13:03:28'),
(176, NULL, 'djadincje@gmail.com', 'bLhjzgkm', '3361011510', 0, '2025-03-08 13:03:33', '2025-03-08 13:03:33'),
(177, 'Hi, kam dashur të di çmimin tuaj', 'ocopesuq299@gmail.com', 'Georgejef', '82384326144', 0, '2025-03-09 15:15:42', '2025-03-09 15:15:42'),
(178, 'Hi, I wanted to know your price.', 'duqotayowud23@gmail.com', 'Islajef', '81925843148', 0, '2025-03-10 14:19:36', '2025-03-10 14:19:36'),
(179, NULL, 'pdorisjf19@gmail.com', 'MCprqyEV', '9714580685', 0, '2025-03-12 10:26:10', '2025-03-12 10:26:10'),
(180, NULL, 'pdorisjf19@gmail.com', 'MCprqyEV', '9714580685', 0, '2025-03-12 10:26:15', '2025-03-12 10:26:15'),
(181, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.info/', 'submissions@searchindex.site', 'Search Engine Index', '2506135607', 0, '2025-03-12 17:35:05', '2025-03-12 17:35:05'),
(182, NULL, 'kassidijenningss5@gmail.com', 'iIWlcdQzMkG', '3416333486', 0, '2025-03-14 01:01:39', '2025-03-14 01:01:39'),
(183, NULL, 'kassidijenningss5@gmail.com', 'iIWlcdQzMkG', '3416333486', 0, '2025-03-14 01:01:42', '2025-03-14 01:01:42'),
(184, 'Aloha, makemake wau eʻike i kāu kumukūʻai.', 'duqotayowud23@gmail.com', 'Johnjef', '88744517122', 0, '2025-03-14 19:07:15', '2025-03-14 19:07:15'),
(185, 'Hi, roeddwn i eisiau gwybod eich pris.', 'ocopesuq299@gmail.com', 'Georgejef', '82755951439', 0, '2025-03-14 20:38:28', '2025-03-14 20:38:28'),
(186, NULL, 'bretacevedsn2005@gmail.com', 'eDWGnTmipVDIcSJ', '4357886811', 0, '2025-03-14 22:22:34', '2025-03-14 22:22:34'),
(187, NULL, 'bretacevedsn2005@gmail.com', 'eDWGnTmipVDIcSJ', '4357886811', 0, '2025-03-14 22:22:44', '2025-03-14 22:22:44'),
(188, 'Hej, jeg ønskede at kende din pris.', 'duqotayowud23@gmail.com', 'Oscarjef', '82822952312', 0, '2025-03-15 00:30:07', '2025-03-15 00:30:07'),
(189, 'Ndewo, achọrọ m ịmara ọnụahịa gị.', 'ocopesuq299@gmail.com', 'Tedjef', '82536635337', 0, '2025-03-15 21:54:37', '2025-03-15 21:54:37'),
(190, NULL, 'walter_gary1993@yahoo.com', 'MSZQLOqiX', '4914235565', 0, '2025-03-16 14:12:41', '2025-03-16 14:12:41'),
(191, NULL, 'walter_gary1993@yahoo.com', 'MSZQLOqiX', '4914235565', 0, '2025-03-16 14:12:45', '2025-03-16 14:12:45'),
(192, 'Sveiki, aš norėjau sužinoti jūsų kainą.', 'duqotayowud23@gmail.com', 'Johnjef', '84936449811', 0, '2025-03-17 05:41:39', '2025-03-17 05:41:39'),
(193, NULL, 'cordon_colin269146@yahoo.com', 'tZUbaCeEcx', '8623599152', 0, '2025-03-17 08:26:35', '2025-03-17 08:26:35'),
(194, NULL, 'cordon_colin269146@yahoo.com', 'tZUbaCeEcx', '8623599152', 0, '2025-03-17 08:26:47', '2025-03-17 08:26:47'),
(195, NULL, 'schmuck_michael1997@yahoo.com', 'DHvuJdYJ', '7184681733', 0, '2025-03-18 12:38:48', '2025-03-18 12:38:48'),
(196, NULL, 'schmuck_michael1997@yahoo.com', 'DHvuJdYJ', '7184681733', 0, '2025-03-18 12:38:56', '2025-03-18 12:38:56'),
(197, 'Nfwhdkjdwj rdqskwjfej wkdwodkwkifjejr okeowjrfiejfiej rowjedowkrfiejfi jrowkorwkjrfejfi jorkdworefoijfeijfowek okdwofjiejgierjfoe wolf-station.com', 'nomin.momin+149i0@mail.ru', 'FrancisIniff', '89374573887', 0, '2025-03-18 23:06:47', '2025-03-18 23:06:47'),
(198, NULL, 'tvillahuff5@gmail.com', 'eZdloeRyGTOyw', '5276968953', 0, '2025-03-19 17:22:12', '2025-03-19 17:22:12'),
(199, NULL, 'tvillahuff5@gmail.com', 'eZdloeRyGTOyw', '5276968953', 0, '2025-03-19 17:22:17', '2025-03-19 17:22:17'),
(200, NULL, 'kellyfloellaeg92@gmail.com', 'JSlwWcRNEt', '2555467234', 0, '2025-03-20 20:45:49', '2025-03-20 20:45:49'),
(201, NULL, 'kellyfloellaeg92@gmail.com', 'JSlwWcRNEt', '2555467234', 0, '2025-03-20 20:45:54', '2025-03-20 20:45:54'),
(202, NULL, 'colemanberniscq1989@gmail.com', 'aGvymgfY', '8810405842', 0, '2025-03-22 02:52:04', '2025-03-22 02:52:04'),
(203, NULL, 'colemanberniscq1989@gmail.com', 'aGvymgfY', '8810405842', 0, '2025-03-22 02:52:15', '2025-03-22 02:52:15'),
(204, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.info/', 'submissions@searchindex.site', 'Search Engine Index', '5161627941', 0, '2025-03-22 06:27:24', '2025-03-22 06:27:24'),
(205, NULL, 'sheilahiq@gmail.com', 'nMHLZfIVJwLLG', '3918139748', 0, '2025-03-22 17:55:35', '2025-03-22 17:55:35'),
(206, NULL, 'sheilahiq@gmail.com', 'nMHLZfIVJwLLG', '3918139748', 0, '2025-03-22 17:55:58', '2025-03-22 17:55:58'),
(207, NULL, 'freewolf.kent341323@yahoo.com', 'EKxwbVlsQsEsiqw', '6819804324', 0, '2025-03-23 09:33:12', '2025-03-23 09:33:12'),
(208, NULL, 'freewolf.kent341323@yahoo.com', 'EKxwbVlsQsEsiqw', '6819804324', 0, '2025-03-23 09:33:19', '2025-03-23 09:33:19'),
(209, 'Здравейте, исках да знам цената ви.', 'aferinohis056@gmail.com', 'Tedjef', '84822657128', 0, '2025-03-23 10:04:41', '2025-03-23 10:04:41'),
(210, 'Drowning in work? Let these 3 Amazing AI Tools help you create: \r\n**Videos in minutes  \r\n**High-quality written content  \r\n**Text-to-speech in seconds  \r\nCut down on time and focus on what matters. http://3amazingaitools.top/', 'kay.alderman@gmail.com', 'Kay Alderman', '818445630', 0, '2025-03-24 14:11:55', '2025-03-24 14:11:55'),
(211, 'Hola, quería saber tu precio..', 'zekisuquc419@gmail.com', 'Johnjef', '83334547267', 0, '2025-03-25 04:14:59', '2025-03-25 04:14:59'),
(212, 'Hola, quería saber tu precio..', 'aferinohis056@gmail.com', 'Robertjef', '86824368127', 0, '2025-03-25 13:07:02', '2025-03-25 13:07:02'),
(213, NULL, 'griffizoeis29@gmail.com', 'UHRusJHnGeKU', '8776282276', 0, '2025-03-26 06:55:17', '2025-03-26 06:55:17'),
(214, NULL, 'griffizoeis29@gmail.com', 'UHRusJHnGeKU', '8776282276', 0, '2025-03-26 06:55:22', '2025-03-26 06:55:22'),
(215, NULL, 'ftayni2002@gmail.com', 'QMxmQGllN', '9432409271', 0, '2025-03-29 12:42:08', '2025-03-29 12:42:08'),
(216, NULL, 'ftayni2002@gmail.com', 'QMxmQGllN', '9432409271', 0, '2025-03-29 12:42:12', '2025-03-29 12:42:12'),
(217, 'Ողջույն, ես ուզում էի իմանալ ձեր գինը.', 'xiceruxuk02@gmail.com', 'Georgejef', '85284692934', 0, '2025-03-29 19:53:07', '2025-03-29 19:53:07'),
(218, 'Kaixo, zure prezioa jakin nahi nuen.', 'aferinohis056@gmail.com', 'Tedjef', '85346957795', 0, '2025-03-30 03:53:53', '2025-03-30 03:53:53'),
(219, NULL, 'kristainbxl18@gmail.com', 'FrBuuHmlRr', '3182783384', 0, '2025-03-30 04:08:26', '2025-03-30 04:08:26'),
(220, NULL, 'kristainbxl18@gmail.com', 'FrBuuHmlRr', '3182783384', 0, '2025-03-30 04:08:38', '2025-03-30 04:08:38'),
(221, 'Salut, ech wollt Äre Präis wëssen.', 'zekisuquc419@gmail.com', 'Islajef', '84932288871', 0, '2025-03-30 11:52:39', '2025-03-30 11:52:39'),
(222, 'Hi, მინდოდა ვიცოდე თქვენი ფასი.', 'zekisuquc419@gmail.com', 'Johnjef', '89771445546', 0, '2025-03-30 16:54:46', '2025-03-30 16:54:46'),
(223, 'Hi,\r\n\r\nIncredible Prices on Top Brands\r\n\r\nAbove 90% off LV, Gucci, Coach, Nike, Air Jordan, Oakley, Rayban, and Armani. Shop at https://luxesource.shop  to explore today.\r\n\r\nTake care,\r\n\r\nJerilyn', 'info@hust.luxesource.shop', 'Jerilyn Hust', '888539299', 0, '2025-03-31 03:22:09', '2025-03-31 03:22:09'),
(224, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.net', 'innes.floy68@hotmail.com', 'Search Engine Index', '3142076958', 0, '2025-04-01 07:46:48', '2025-04-01 07:46:48'),
(225, NULL, 'selletifanmy37@gmail.com', 'uMYMgvoVaG', '9874437668', 0, '2025-04-01 20:13:21', '2025-04-01 20:13:21'),
(226, NULL, 'selletifanmy37@gmail.com', 'uMYMgvoVaG', '9874437668', 0, '2025-04-01 20:13:27', '2025-04-01 20:13:27'),
(227, 'fto792', 'pazapz@mailbox.in.ua', 'pazapz@mailbox.in.ua', '* * * Unlock Free Spins Today: http://fertingerpolska.pl/?nidf2q * * * hs=fef6ac9a335b95a21cb0139f99c010e7* х', 0, '2025-04-01 22:17:14', '2025-04-01 22:17:14'),
(228, 'idys7m', 'pazapz@mailbox.in.ua', 'pazapz@mailbox.in.ua', '* * * <a href=\"http://fertingerpolska.pl/?nidf2q\">Get Free Bitcoin Now</a> * * * hs=fef6ac9a335b95a21cb0139f99c010e7* х', 0, '2025-04-01 22:17:27', '2025-04-01 22:17:27'),
(229, 'Hi, მინდოდა ვიცოდე თქვენი ფასი.', 'aferinohis056@gmail.com', 'Robertjef', '82462624727', 0, '2025-04-02 05:09:04', '2025-04-02 05:09:04'),
(230, 'Ola, quería saber o seu prezo.', 'zekisuquc419@gmail.com', 'Oscarjef', '83862184641', 0, '2025-04-04 06:09:17', '2025-04-04 06:09:17'),
(231, NULL, 'idjerip7@gmail.com', 'KoAfKzHKLx', '8294682906', 0, '2025-04-05 03:33:14', '2025-04-05 03:33:14'),
(232, NULL, 'idjerip7@gmail.com', 'KoAfKzHKLx', '8294682906', 0, '2025-04-05 03:33:21', '2025-04-05 03:33:21'),
(233, NULL, 'ggutierreze56@gmail.com', 'wfnYNhsTEglz', '8151044355', 0, '2025-04-05 10:55:52', '2025-04-05 10:55:52'),
(234, NULL, 'ggutierreze56@gmail.com', 'wfnYNhsTEglz', '8151044355', 0, '2025-04-05 10:55:58', '2025-04-05 10:55:58'),
(235, NULL, 'hortbardr96@gmail.com', 'epElTKEtFlGX', '9238925113', 0, '2025-04-06 04:20:49', '2025-04-06 04:20:49'),
(236, NULL, 'hortbardr96@gmail.com', 'epElTKEtFlGX', '9238925113', 0, '2025-04-06 04:20:54', '2025-04-06 04:20:54'),
(237, 'Sawubona, bengifuna ukwazi intengo yakho.', 'xiceruxuk02@gmail.com', 'Georgejef', '81713518976', 0, '2025-04-06 08:23:35', '2025-04-06 08:23:35'),
(238, 'Hi, roeddwn i eisiau gwybod eich pris.', 'aferinohis056@gmail.com', 'Tedjef', '82615313447', 0, '2025-04-06 16:27:10', '2025-04-06 16:27:10'),
(239, NULL, 'ugarrison1981@gmail.com', 'NWwDUJsTJJEs', '2625378758', 0, '2025-04-07 07:55:18', '2025-04-07 07:55:18'),
(240, NULL, 'ugarrison1981@gmail.com', 'NWwDUJsTJJEs', '2625378758', 0, '2025-04-07 07:55:25', '2025-04-07 07:55:25'),
(241, 'হাই, আমি আপনার মূল্য জানতে চেয়েছিলাম.', 'zekisuquc419@gmail.com', 'Johnjef', '86653865395', 0, '2025-04-07 15:48:05', '2025-04-07 15:48:05'),
(242, NULL, 'gisleinai@gmail.com', 'USNYSaovQG', '3661766536', 0, '2025-04-08 00:39:21', '2025-04-08 00:39:21'),
(243, NULL, 'gisleinai@gmail.com', 'USNYSaovQG', '3661766536', 0, '2025-04-08 00:39:26', '2025-04-08 00:39:26'),
(244, NULL, 'tyler.krishnamoorthy208659@yahoo.com', 'OPWynmVP', '8237270303', 0, '2025-04-08 16:46:10', '2025-04-08 16:46:10'),
(245, NULL, 'tyler.krishnamoorthy208659@yahoo.com', 'OPWynmVP', '8237270303', 0, '2025-04-08 16:46:14', '2025-04-08 16:46:14'),
(246, NULL, 'cummingsdjordan@gmail.com', 'cdqRTLyK', '8967127650', 0, '2025-04-08 21:25:08', '2025-04-08 21:25:08'),
(247, NULL, 'cummingsdjordan@gmail.com', 'cdqRTLyK', '8967127650', 0, '2025-04-08 21:25:17', '2025-04-08 21:25:17'),
(248, NULL, 'djordjinmcgrathh@gmail.com', 'JGhcOqnVN', '6463696951', 0, '2025-04-10 12:08:39', '2025-04-10 12:08:39'),
(249, NULL, 'djordjinmcgrathh@gmail.com', 'JGhcOqnVN', '6463696951', 0, '2025-04-10 12:08:43', '2025-04-10 12:08:43'),
(250, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.net', 'kerferd.magnolia@gmail.com', 'Search Engine Index', '9114070439', 0, '2025-04-11 05:48:48', '2025-04-11 05:48:48'),
(251, NULL, 'keithheidenux@gmail.com', 'PgGJjfAXYTRwfZ', '5620967591', 0, '2025-04-12 03:15:05', '2025-04-12 03:15:05'),
(252, NULL, 'keithheidenux@gmail.com', 'PgGJjfAXYTRwfZ', '5620967591', 0, '2025-04-12 03:15:12', '2025-04-12 03:15:12'),
(253, 'Hi, მინდოდა ვიცოდე თქვენი ფასი.', 'zekisuquc419@gmail.com', 'Johnjef', '84241883741', 0, '2025-04-12 11:42:13', '2025-04-12 11:42:13'),
(254, 'Hi, kam dashur të di çmimin tuaj', 'aferinohis056@gmail.com', 'Tedjef', '86878329814', 0, '2025-04-12 17:12:24', '2025-04-12 17:12:24'),
(255, 'Drowning in work? Let these 3 Amazing AI Tools help you create: \r\n**Videos in minutes  \r\n**High-quality written content  \r\n**Text-to-speech in seconds  \r\nCut down on time and focus on what matters. http://3amazingaitools.top/', 'mickie.slessor7@gmail.com', 'Mickie Slessor', NULL, 0, '2025-04-13 07:16:50', '2025-04-13 07:16:50'),
(256, NULL, 'jasminjenningstr47@gmail.com', 'bukfVGDgvBhjX', '3251660129', 0, '2025-04-13 09:22:09', '2025-04-13 09:22:09'),
(257, NULL, 'jasminjenningstr47@gmail.com', 'bukfVGDgvBhjX', '3251660129', 0, '2025-04-13 09:22:13', '2025-04-13 09:22:13'),
(258, NULL, 'neighbors.travis332871@yahoo.com', 'OkQPKNGgyUbxeAv', '7236362476', 0, '2025-04-13 15:14:51', '2025-04-13 15:14:51'),
(259, NULL, 'neighbors.travis332871@yahoo.com', 'OkQPKNGgyUbxeAv', '7236362476', 0, '2025-04-13 15:14:57', '2025-04-13 15:14:57'),
(260, NULL, 'rhaasbw@gmail.com', 'bxHXoUMPioAF', '5531803365', 0, '2025-04-14 21:40:17', '2025-04-14 21:40:17'),
(261, NULL, 'rhaasbw@gmail.com', 'bxHXoUMPioAF', '5531803365', 0, '2025-04-14 21:40:30', '2025-04-14 21:40:30'),
(262, NULL, 'arlifreyqg34@gmail.com', 'AYXtNuAxkGtMgct', '8629375724', 0, '2025-04-15 00:19:41', '2025-04-15 00:19:41'),
(263, NULL, 'arlifreyqg34@gmail.com', 'AYXtNuAxkGtMgct', '8629375724', 0, '2025-04-15 00:19:45', '2025-04-15 00:19:45'),
(264, NULL, 'crawflinn49@gmail.com', 'VxEOjGDaBTLvn', '7648466869', 0, '2025-04-15 12:51:17', '2025-04-15 12:51:17'),
(265, NULL, 'crawflinn49@gmail.com', 'VxEOjGDaBTLvn', '7648466869', 0, '2025-04-15 12:51:24', '2025-04-15 12:51:24'),
(266, 'Ciao, volevo sapere il tuo prezzo.', 'xiceruxuk02@gmail.com', 'Georgejef', '82362845794', 0, '2025-04-16 13:36:27', '2025-04-16 13:36:27'),
(267, 'Customers trust verified businesses—are you one of them? Vetted gives you **instant credibility for free**—sign up now! https://vettedprobusiness.my/', 'mosher.daryl63@yahoo.com', 'Daryl Mosher', '3887365458', 0, '2025-04-16 19:04:57', '2025-04-16 19:04:57'),
(268, 'Still paying Yelp, Angi & BBB to get leads? Stop wasting money—Vetted is **free forever** and works better! https://vettedprobusiness.my/', 'latesha.steil63@gmail.com', 'Latesha Steil', '85268217', 0, '2025-04-17 12:02:36', '2025-04-17 12:02:36'),
(269, NULL, 'scottmert76@gmail.com', 'NmJTUsSYN', '9605964270', 0, '2025-04-17 12:48:19', '2025-04-17 12:48:19'),
(270, 'f2yajb', 'pazapz@mailbox.in.ua', 'pazapz@mailbox.in.ua', '* * * Get Free Bitcoin Now: http://minneapolis-lakes.com/index.php?gwn4yq * * * hs=fef6ac9a335b95a21cb0139f99c010e7* ххх*', 0, '2025-04-18 10:00:59', '2025-04-18 10:00:59'),
(271, 'f2yajb', 'pazapz@mailbox.in.ua', 'pazapz@mailbox.in.ua', '* * * <a href=\"http://minneapolis-lakes.com/index.php?gwn4yq\">Snag Your Free Gift</a> * * * hs=fef6ac9a335b95a21cb0139f99c010e7* ххх*', 0, '2025-04-18 10:01:00', '2025-04-18 10:01:00'),
(272, NULL, 'korrirodriguezc2005@gmail.com', 'nCwKmMOlngG', '6965767879', 0, '2025-04-18 15:08:23', '2025-04-18 15:08:23'),
(273, NULL, 'korrirodriguezc2005@gmail.com', 'nCwKmMOlngG', '6965767879', 0, '2025-04-18 15:08:29', '2025-04-18 15:08:29'),
(274, 'Hi, ego volo scire vestri pretium.', 'xiceruxuk02@gmail.com', 'Georgejef', '87197569484', 0, '2025-04-18 17:12:58', '2025-04-18 17:12:58'),
(275, NULL, 'caindeinu7@gmail.com', 'xtYcJGeO', '4728310580', 0, '2025-04-19 03:28:52', '2025-04-19 03:28:52'),
(276, NULL, 'caindeinu7@gmail.com', 'xtYcJGeO', '4728310580', 0, '2025-04-19 03:28:56', '2025-04-19 03:28:56'),
(277, NULL, 'aetelfritzlq1981@gmail.com', 'kLKGBAWlWLDX', '6508935176', 0, '2025-04-19 21:19:11', '2025-04-19 21:19:11'),
(278, NULL, 'aetelfritzlq1981@gmail.com', 'kLKGBAWlWLDX', '6508935176', 0, '2025-04-19 21:19:15', '2025-04-19 21:19:15'),
(279, 'Discover how to effortlessly create, grow, and monetize faceless YouTube channels using AI with our new video course.\r\n\r\nLearn more: https://furtherinfo.info/faceless', 'wilmer.pontiff@yahoo.com', 'Wilmer Pontiff', NULL, 0, '2025-04-20 17:26:45', '2025-04-20 17:26:45'),
(280, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.net', 'register@escmb.com', 'Search Engine Index', '3074727743', 0, '2025-04-21 04:08:53', '2025-04-21 04:08:53'),
(281, 'Hola, quería saber tu precio..', 'zekisuquc419@gmail.com', 'Islajef', '84246929644', 0, '2025-04-21 06:14:27', '2025-04-21 06:14:27'),
(282, 'Hi http://wolf-station.com/fekal0911 Administrator', 'pirduhina96@gmail.com', 'Hi http://wolf-station.com/fekal0911 Administrator', '3203047261', 0, '2025-04-21 13:09:51', '2025-04-21 13:09:51'),
(283, NULL, 'wovacame1985@yahoo.com', 'TCxQnkPeNNsbc', '5669216787', 0, '2025-04-21 20:45:29', '2025-04-21 20:45:29'),
(284, NULL, 'wovacame1985@yahoo.com', 'TCxQnkPeNNsbc', '5669216787', 0, '2025-04-21 20:45:33', '2025-04-21 20:45:33'),
(285, NULL, 'hkillianf53@gmail.com', 'FaGTWtyIUY', '6545288032', 0, '2025-04-22 10:20:22', '2025-04-22 10:20:22'),
(286, NULL, 'hkillianf53@gmail.com', 'FaGTWtyIUY', '6545288032', 0, '2025-04-22 10:20:24', '2025-04-22 10:20:24'),
(287, NULL, 'belliottc63@gmail.com', 'xsEufgfmhjkeSW', '8332881850', 0, '2025-04-22 11:37:10', '2025-04-22 11:37:10'),
(288, NULL, 'sesantalip1974@yahoo.com', 'LJVzCAmcLhwQC', '9477164210', 0, '2025-04-23 10:42:16', '2025-04-23 10:42:16'),
(289, NULL, 'sesantalip1974@yahoo.com', 'LJVzCAmcLhwQC', '9477164210', 0, '2025-04-23 10:42:21', '2025-04-23 10:42:21'),
(290, 'Sveiki, es gribēju zināt savu cenu.', 'aferinohis056@gmail.com', 'Tedjef', '84599387523', 0, '2025-04-23 16:51:57', '2025-04-23 16:51:57'),
(291, NULL, 'kassboothio1994@gmail.com', 'mxLoGqIJdW', '6193946068', 0, '2025-04-24 13:46:03', '2025-04-24 13:46:03'),
(292, NULL, 'kassboothio1994@gmail.com', 'mxLoGqIJdW', '6193946068', 0, '2025-04-24 13:46:10', '2025-04-24 13:46:10'),
(293, 'Ողջույն, ես ուզում էի իմանալ ձեր գինը.', 'zekisuquc419@gmail.com', 'Johnjef', '81362981677', 0, '2025-04-24 19:52:10', '2025-04-24 19:52:10');
INSERT INTO `massages` (`massage_id`, `massage`, `email`, `name`, `phone`, `is_show`, `created_at`, `updated_at`) VALUES
(294, 'Sveiki, aš norėjau sužinoti jūsų kainą.', 'zekisuquc419@gmail.com', 'Johnjef', '85375227469', 0, '2025-05-01 20:22:51', '2025-05-01 20:22:51'),
(295, NULL, 'hobbsmed7@gmail.com', 'vWCnVCCiYPuU', '4674317097', 0, '2025-05-02 10:26:35', '2025-05-02 10:26:35'),
(296, NULL, 'hobbsmed7@gmail.com', 'vWCnVCCiYPuU', '4674317097', 0, '2025-05-02 10:26:41', '2025-05-02 10:26:41'),
(297, 'Dia duit, theastaigh uaim do phraghas a fháil.', 'aferinohis056@gmail.com', 'Tedjef', '83946444145', 0, '2025-05-02 12:27:21', '2025-05-02 12:27:21'),
(298, NULL, 'dmadizinr@gmail.com', 'FRtmOKrCa', '2407043344', 0, '2025-05-03 07:37:35', '2025-05-03 07:37:35'),
(299, NULL, 'dmadizinr@gmail.com', 'FRtmOKrCa', '2407043344', 0, '2025-05-03 07:37:41', '2025-05-03 07:37:41'),
(300, NULL, 'bartgozale1987@yahoo.com', 'BcOqLRkDIUdjWM', '8511446207', 0, '2025-05-04 03:53:57', '2025-05-04 03:53:57'),
(301, NULL, 'bartgozale1987@yahoo.com', 'BcOqLRkDIUdjWM', '8511446207', 0, '2025-05-04 03:54:00', '2025-05-04 03:54:00'),
(302, 'Γεια σου, ήθελα να μάθω την τιμή σας.', 'xiceruxuk02@gmail.com', 'Georgejef', '83155146874', 0, '2025-05-04 04:15:10', '2025-05-04 04:15:10'),
(303, NULL, 'konnerk2001@gmail.com', 'ZyRdvnwBVWvk', '8316598636', 0, '2025-05-04 10:52:26', '2025-05-04 10:52:26'),
(304, NULL, 'konnerk2001@gmail.com', 'ZyRdvnwBVWvk', '8316598636', 0, '2025-05-04 10:52:29', '2025-05-04 10:52:29'),
(305, NULL, 'mshelbip@gmail.com', 'kaXycEZH', '7757468824', 0, '2025-05-05 12:24:40', '2025-05-05 12:24:40'),
(306, NULL, 'mshelbip@gmail.com', 'kaXycEZH', '7757468824', 0, '2025-05-05 12:24:44', '2025-05-05 12:24:44'),
(307, NULL, 'djeikobdavilac36@gmail.com', 'svQinaxArW', '2219062582', 0, '2025-05-05 21:34:14', '2025-05-05 21:34:14'),
(308, NULL, 'djeikobdavilac36@gmail.com', 'svQinaxArW', '2219062582', 0, '2025-05-05 21:34:18', '2025-05-05 21:34:18'),
(309, NULL, 'berslehazre1986@yahoo.com', 'DQxSpGWtTZP', '7795870559', 0, '2025-05-07 00:37:15', '2025-05-07 00:37:15'),
(310, NULL, 'berslehazre1986@yahoo.com', 'DQxSpGWtTZP', '7795870559', 0, '2025-05-07 00:37:21', '2025-05-07 00:37:21'),
(311, NULL, 'keilinnriversnf@gmail.com', 'IpzIDewZE', '8918808988', 0, '2025-05-08 09:07:12', '2025-05-08 09:07:12'),
(312, NULL, 'keilinnriversnf@gmail.com', 'IpzIDewZE', '8918808988', 0, '2025-05-08 09:07:16', '2025-05-08 09:07:16'),
(313, NULL, 'rachelrindy157019@yahoo.com', 'EtajqkGesnrjIkL', '2827827973', 0, '2025-05-08 13:10:07', '2025-05-08 13:10:07'),
(314, NULL, 'rachelrindy157019@yahoo.com', 'EtajqkGesnrjIkL', '2827827973', 0, '2025-05-08 13:10:10', '2025-05-08 13:10:10'),
(315, NULL, 'edaltonx95@gmail.com', 'QJthfwMcE', '6296407586', 0, '2025-05-08 22:26:36', '2025-05-08 22:26:36'),
(316, NULL, 'edaltonx95@gmail.com', 'QJthfwMcE', '6296407586', 0, '2025-05-08 22:26:39', '2025-05-08 22:26:39'),
(317, NULL, 'verinamarshtx2001@gmail.com', 'CdqkDOXUedPy', '3857525316', 0, '2025-05-09 13:41:04', '2025-05-09 13:41:04'),
(318, NULL, 'verinamarshtx2001@gmail.com', 'CdqkDOXUedPy', '3857525316', 0, '2025-05-09 13:41:10', '2025-05-09 13:41:10'),
(319, NULL, 'basscherk49@gmail.com', 'dnYSZwzhrCAJ', '9614114942', 0, '2025-05-09 20:30:21', '2025-05-09 20:30:21'),
(320, NULL, 'basscherk49@gmail.com', 'dnYSZwzhrCAJ', '9614114942', 0, '2025-05-09 20:30:27', '2025-05-09 20:30:27'),
(321, NULL, 'wardpersworvay1985@yahoo.com', 'FYKSGvDLHOFmm', '4350726982', 0, '2025-05-09 21:45:33', '2025-05-09 21:45:33'),
(322, NULL, 'dollayasparks36@gmail.com', 'nnQKTfMgQLc', '2633428572', 0, '2025-05-11 05:14:09', '2025-05-11 05:14:09'),
(323, NULL, 'dollayasparks36@gmail.com', 'nnQKTfMgQLc', '2633428572', 0, '2025-05-11 05:14:11', '2025-05-11 05:14:11'),
(324, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.net', 'register@escmb.com', 'Search Engine Index', NULL, 0, '2025-05-11 10:35:09', '2025-05-11 10:35:09'),
(325, NULL, 'landrykloder15@gmail.com', 'lNDhchBZCh', '2192560368', 0, '2025-05-11 17:39:10', '2025-05-11 17:39:10'),
(326, NULL, 'landrykloder15@gmail.com', 'lNDhchBZCh', '2192560368', 0, '2025-05-11 17:39:19', '2025-05-11 17:39:19'),
(327, NULL, 'serenaardon228042@yahoo.com', 'ktOUqmWZsE', '4697844138', 0, '2025-05-12 11:11:46', '2025-05-12 11:11:46'),
(328, NULL, 'serenaardon228042@yahoo.com', 'ktOUqmWZsE', '4697844138', 0, '2025-05-12 11:11:48', '2025-05-12 11:11:48'),
(329, NULL, 'rungtassanakulsarah743187@yahoo.com', 'OusdwMtwAdos', '7982099041', 0, '2025-05-12 11:44:15', '2025-05-12 11:44:15'),
(330, NULL, 'rungtassanakulsarah743187@yahoo.com', 'OusdwMtwAdos', '7982099041', 0, '2025-05-12 11:44:18', '2025-05-12 11:44:18'),
(331, NULL, 'malachimaciase@gmail.com', 'LJYxzdqgwEKoR', '5136461438', 0, '2025-05-12 13:13:17', '2025-05-12 13:13:17'),
(332, NULL, 'malachimaciase@gmail.com', 'LJYxzdqgwEKoR', '5136461438', 0, '2025-05-12 13:13:24', '2025-05-12 13:13:24'),
(333, NULL, 'dominguezmonica735198@yahoo.com', 'TbwezeEgMkKNOCg', '7397567119', 0, '2025-05-12 15:57:46', '2025-05-12 15:57:46'),
(334, NULL, 'dominguezmonica735198@yahoo.com', 'TbwezeEgMkKNOCg', '7397567119', 0, '2025-05-12 15:57:51', '2025-05-12 15:57:51'),
(335, NULL, 'filippariceqk@gmail.com', 'LJvwGQOnZ', '9968014141', 0, '2025-05-13 06:23:48', '2025-05-13 06:23:48'),
(336, NULL, 'filippariceqk@gmail.com', 'LJvwGQOnZ', '9968014141', 0, '2025-05-13 06:23:52', '2025-05-13 06:23:52'),
(337, NULL, 'kasidifischer30@gmail.com', 'EkrmOLuFlcqxRJk', '2980961193', 0, '2025-05-13 11:21:22', '2025-05-13 11:21:22'),
(338, NULL, 'kasidifischer30@gmail.com', 'EkrmOLuFlcqxRJk', '2980961193', 0, '2025-05-13 11:21:25', '2025-05-13 11:21:25'),
(339, NULL, 'elvinaburtonxq1994@gmail.com', 'TEaxcEJGcidFGJ', '6938996500', 0, '2025-05-14 13:33:10', '2025-05-14 13:33:10'),
(340, NULL, 'elvinaburtonxq1994@gmail.com', 'TEaxcEJGcidFGJ', '6938996500', 0, '2025-05-14 13:33:13', '2025-05-14 13:33:13'),
(341, NULL, 'dduffyg28@gmail.com', 'nCBqGNYPUkCHgA', '2275182573', 0, '2025-05-14 18:34:12', '2025-05-14 18:34:12'),
(342, NULL, 'dduffyg28@gmail.com', 'nCBqGNYPUkCHgA', '2275182573', 0, '2025-05-14 18:34:17', '2025-05-14 18:34:17'),
(343, NULL, 'bonifeisbolton1996@gmail.com', 'YJKMGpNsRiwv', '8328065254', 0, '2025-05-15 02:50:51', '2025-05-15 02:50:51'),
(344, NULL, 'bonifeisbolton1996@gmail.com', 'YJKMGpNsRiwv', '8328065254', 0, '2025-05-15 02:50:55', '2025-05-15 02:50:55'),
(345, NULL, 'pughdell1@gmail.com', 'zwYIujlBszYKxC', '9531562431', 0, '2025-05-15 08:03:49', '2025-05-15 08:03:49'),
(346, NULL, 'pughdell1@gmail.com', 'zwYIujlBszYKxC', '9531562431', 0, '2025-05-15 08:03:56', '2025-05-15 08:03:56'),
(347, NULL, 'abeigaelbarrettq3@gmail.com', 'BNzTofidrAAMaUa', '9292565825', 0, '2025-05-15 08:17:30', '2025-05-15 08:17:30'),
(348, NULL, 'abeigaelbarrettq3@gmail.com', 'BNzTofidrAAMaUa', '9292565825', 0, '2025-05-15 08:17:35', '2025-05-15 08:17:35'),
(349, NULL, 'andreasbreeze384770@yahoo.com', 'XCMmrIhvIyvn', '5537604046', 0, '2025-05-15 13:36:12', '2025-05-15 13:36:12'),
(350, NULL, 'andreasbreeze384770@yahoo.com', 'XCMmrIhvIyvn', '5537604046', 0, '2025-05-15 13:36:18', '2025-05-15 13:36:18'),
(351, NULL, 'animarti2006@gmail.com', 'bYVdOwIg', '2061094538', 0, '2025-05-16 15:45:54', '2025-05-16 15:45:54'),
(352, NULL, 'animarti2006@gmail.com', 'bYVdOwIg', '2061094538', 0, '2025-05-16 15:45:57', '2025-05-16 15:45:57'),
(353, NULL, 'edwarreimonyk73@gmail.com', 'koXWdoxMzwjFDhs', '5274088165', 0, '2025-05-17 02:05:46', '2025-05-17 02:05:46'),
(354, NULL, 'pryr1999@gmail.com', 'fAIaDjprOLtGrB', '9707570523', 0, '2025-05-17 03:13:13', '2025-05-17 03:13:13'),
(355, NULL, 'pryr1999@gmail.com', 'fAIaDjprOLtGrB', '9707570523', 0, '2025-05-17 03:13:18', '2025-05-17 03:13:18'),
(356, NULL, 'hansongregory589671@yahoo.com', 'gMshVWlcIz', '6471508862', 0, '2025-05-17 08:24:20', '2025-05-17 08:24:20'),
(357, NULL, 'hansongregory589671@yahoo.com', 'gMshVWlcIz', '6471508862', 0, '2025-05-17 08:24:25', '2025-05-17 08:24:25'),
(358, NULL, 'dwrightyc@gmail.com', 'IPAyXIIstoslVW', '5737958275', 0, '2025-05-17 11:21:53', '2025-05-17 11:21:53'),
(359, NULL, 'dwrightyc@gmail.com', 'IPAyXIIstoslVW', '5737958275', 0, '2025-05-17 11:21:59', '2025-05-17 11:21:59'),
(360, NULL, 'michaelnedovic124363@yahoo.com', 'wkrexKEi', '3102440429', 0, '2025-05-17 20:31:52', '2025-05-17 20:31:52'),
(361, NULL, 'michaelnedovic124363@yahoo.com', 'wkrexKEi', '3102440429', 0, '2025-05-17 20:31:56', '2025-05-17 20:31:56'),
(362, NULL, 'choynor32@gmail.com', 'PAUQazpSTPuk', '2691303358', 0, '2025-05-18 12:01:57', '2025-05-18 12:01:57'),
(363, NULL, 'choynor32@gmail.com', 'PAUQazpSTPuk', '2691303358', 0, '2025-05-18 12:02:03', '2025-05-18 12:02:03'),
(364, NULL, 'evongg4@gmail.com', 'SqXmULeeCGiS', '5092130790', 0, '2025-05-18 13:46:35', '2025-05-18 13:46:35'),
(365, NULL, 'evongg4@gmail.com', 'SqXmULeeCGiS', '5092130790', 0, '2025-05-18 13:46:37', '2025-05-18 13:46:37'),
(366, NULL, 'derbimeyersco2002@gmail.com', 'pxiyxxlCsJpp', '9864855833', 0, '2025-05-19 04:32:55', '2025-05-19 04:32:55'),
(367, NULL, 'derbimeyersco2002@gmail.com', 'pxiyxxlCsJpp', '9864855833', 0, '2025-05-19 04:33:00', '2025-05-19 04:33:00'),
(368, NULL, 'aeskm3@gmail.com', 'PHrHvpIlrM', '2807344871', 0, '2025-05-19 07:40:07', '2025-05-19 07:40:07'),
(369, NULL, 'aeskm3@gmail.com', 'PHrHvpIlrM', '2807344871', 0, '2025-05-19 07:40:15', '2025-05-19 07:40:15'),
(370, 'Hallo, ek wou jou prys ken.', 'zekisuquc419@gmail.com', 'Leejef', '83577734221', 0, '2025-05-19 22:04:21', '2025-05-19 22:04:21'),
(371, NULL, 'gonzlareive@gmail.com', 'DBNaNFkSBtNqTiE', '7606198377', 0, '2025-05-20 01:47:16', '2025-05-20 01:47:16'),
(372, NULL, 'rachilgbm@gmail.com', 'ySDMNnGRt', '7486952399', 0, '2025-05-20 17:41:05', '2025-05-20 17:41:05'),
(373, NULL, 'hunterpeitonp5@gmail.com', 'xKTbImtfvKQhn', '8151092435', 0, '2025-05-21 03:22:49', '2025-05-21 03:22:49'),
(374, NULL, 'hunterpeitonp5@gmail.com', 'xKTbImtfvKQhn', '8151092435', 0, '2025-05-21 03:22:55', '2025-05-21 03:22:55'),
(375, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.net', 'register@escmb.com', 'Search Engine Index', '683870412', 0, '2025-05-21 04:55:59', '2025-05-21 04:55:59'),
(376, NULL, 'eglantinawt22@gmail.com', 'pqlBvadl', '3739335571', 0, '2025-05-21 08:54:51', '2025-05-21 08:54:51'),
(377, NULL, 'eglantinawt22@gmail.com', 'pqlBvadl', '3739335571', 0, '2025-05-21 08:54:56', '2025-05-21 08:54:56'),
(378, NULL, 'wongindiana89@gmail.com', 'DcYIhbojihMh', '8326024103', 0, '2025-05-21 15:29:32', '2025-05-21 15:29:32'),
(379, NULL, 'lindafigueroa797306@yahoo.com', 'xtFYBiNOLhZ', '4933471102', 0, '2025-05-21 23:01:16', '2025-05-21 23:01:16'),
(380, NULL, 'lindafigueroa797306@yahoo.com', 'xtFYBiNOLhZ', '4933471102', 0, '2025-05-21 23:01:26', '2025-05-21 23:01:26'),
(381, NULL, 'rmelorice5@gmail.com', 'MYQQSyvpDxZFQO', '6280331615', 0, '2025-05-22 03:32:42', '2025-05-22 03:32:42'),
(382, NULL, 'rmelorice5@gmail.com', 'MYQQSyvpDxZFQO', '6280331615', 0, '2025-05-22 03:32:51', '2025-05-22 03:32:51'),
(383, NULL, 'gemmalew32@gmail.com', 'cCCddbsqi', '9435291634', 0, '2025-05-22 05:26:17', '2025-05-22 05:26:17'),
(384, NULL, 'gemmalew32@gmail.com', 'cCCddbsqi', '9435291634', 0, '2025-05-22 05:26:21', '2025-05-22 05:26:21'),
(385, NULL, 'mezamarkei32@gmail.com', 'EKSeETaO', '3506133167', 0, '2025-05-22 15:57:14', '2025-05-22 15:57:14'),
(386, NULL, 'mezamarkei32@gmail.com', 'EKSeETaO', '3506133167', 0, '2025-05-22 15:57:18', '2025-05-22 15:57:18'),
(387, NULL, 'russellmelinda183334@yahoo.com', 'FqXqXRJhMx', '3426599239', 0, '2025-05-23 14:03:00', '2025-05-23 14:03:00'),
(388, NULL, 'russellmelinda183334@yahoo.com', 'FqXqXRJhMx', '3426599239', 0, '2025-05-23 14:03:05', '2025-05-23 14:03:05'),
(389, NULL, 'kilianblake47@gmail.com', 'RHxLdeTnsMYTBg', '7234988466', 0, '2025-05-23 23:16:24', '2025-05-23 23:16:24'),
(390, NULL, 'kilianblake47@gmail.com', 'RHxLdeTnsMYTBg', '7234988466', 0, '2025-05-23 23:16:28', '2025-05-23 23:16:28'),
(391, NULL, 'tiffanyroy1996@yahoo.com', 'KLFodOYSEmC', '2069705653', 0, '2025-05-24 17:19:29', '2025-05-24 17:19:29'),
(392, NULL, 'tiffanyroy1996@yahoo.com', 'KLFodOYSEmC', '2069705653', 0, '2025-05-24 17:19:34', '2025-05-24 17:19:34'),
(393, NULL, 'bantstanle5@gmail.com', 'RVDkDspl', '2804588116', 0, '2025-05-25 15:56:49', '2025-05-25 15:56:49'),
(394, NULL, 'bantstanle5@gmail.com', 'RVDkDspl', '2804588116', 0, '2025-05-25 15:56:54', '2025-05-25 15:56:54'),
(395, NULL, 'jonesnatalie505139@yahoo.com', 'HsAOLLUtGm', '6287751899', 0, '2025-05-25 23:36:16', '2025-05-25 23:36:16'),
(396, NULL, 'jonesnatalie505139@yahoo.com', 'HsAOLLUtGm', '6287751899', 0, '2025-05-25 23:36:20', '2025-05-25 23:36:20'),
(397, NULL, 'hyntleiwaltersho16@gmail.com', 'lYSaBVjsS', '4180906230', 0, '2025-05-26 03:18:13', '2025-05-26 03:18:13'),
(398, NULL, 'hyntleiwaltersho16@gmail.com', 'lYSaBVjsS', '4180906230', 0, '2025-05-26 03:18:17', '2025-05-26 03:18:17'),
(399, 'Sveiki, aš norėjau sužinoti jūsų kainą.', 'yawiviseya67@gmail.com', 'Charliejef', '82625965384', 0, '2025-05-26 03:30:00', '2025-05-26 03:30:00'),
(400, NULL, 'rushtilq@gmail.com', 'COYsmcYT', '4668890023', 0, '2025-05-26 09:38:16', '2025-05-26 09:38:16'),
(401, NULL, 'rushtilq@gmail.com', 'COYsmcYT', '4668890023', 0, '2025-05-26 09:38:22', '2025-05-26 09:38:22'),
(402, NULL, 'liibrennan50@gmail.com', 'FJaqKaYpduPD', '2876516108', 0, '2025-05-28 00:05:46', '2025-05-28 00:05:46'),
(403, NULL, 'liibrennan50@gmail.com', 'FJaqKaYpduPD', '2876516108', 0, '2025-05-28 00:05:53', '2025-05-28 00:05:53'),
(404, 'Hej, jeg ønskede at kende din pris.', 'xiceruxuk02@gmail.com', 'Charliejef', '83519387339', 0, '2025-05-28 04:39:17', '2025-05-28 04:39:17'),
(405, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.net', 'register@escmb.com', 'Search Engine Index', '362438014', 0, '2025-05-28 04:56:14', '2025-05-28 04:56:14'),
(406, NULL, 'merrittaltairtx81@gmail.com', 'OPWzZnGuOPCBRgf', '4304748514', 0, '2025-05-28 06:11:17', '2025-05-28 06:11:17'),
(407, NULL, 'merrittaltairtx81@gmail.com', 'OPWzZnGuOPCBRgf', '4304748514', 0, '2025-05-28 06:11:27', '2025-05-28 06:11:27'),
(408, NULL, 'liibrennan50@gmail.com', 'oHGMrFCGWrAHi', '6931924465', 0, '2025-05-28 09:20:49', '2025-05-28 09:20:49'),
(409, NULL, 'liibrennan50@gmail.com', 'oHGMrFCGWrAHi', '6931924465', 0, '2025-05-28 09:20:57', '2025-05-28 09:20:57'),
(410, NULL, 'schultdjyl37@gmail.com', 'uYjbUkMDDOGXoRS', '8169300363', 0, '2025-05-28 14:17:34', '2025-05-28 14:17:34'),
(411, NULL, 'schultdjyl37@gmail.com', 'uYjbUkMDDOGXoRS', '8169300363', 0, '2025-05-28 14:17:43', '2025-05-28 14:17:43'),
(412, NULL, 'djoandrapowellfb2005@gmail.com', 'otYAoZaBxxX', '9940071204', 0, '2025-05-28 22:17:55', '2025-05-28 22:17:55'),
(413, NULL, 'djoandrapowellfb2005@gmail.com', 'otYAoZaBxxX', '9940071204', 0, '2025-05-28 22:18:02', '2025-05-28 22:18:02'),
(414, NULL, 'kirstcocs@gmail.com', 'qfejZCFDOKmKIp', '9370112552', 0, '2025-05-29 01:46:50', '2025-05-29 01:46:50'),
(415, NULL, 'kirstcocs@gmail.com', 'qfejZCFDOKmKIp', '9370112552', 0, '2025-05-29 01:46:58', '2025-05-29 01:46:58'),
(416, NULL, 'mbernadainrm61@gmail.com', 'kBVDkcyjkga', '9114361144', 0, '2025-05-29 09:18:45', '2025-05-29 09:18:45'),
(417, NULL, 'mbernadainrm61@gmail.com', 'kBVDkcyjkga', '9114361144', 0, '2025-05-29 09:18:56', '2025-05-29 09:18:56'),
(418, NULL, 'jeffbrenneman980968@yahoo.com', 'cYlDlrcuKwQN', '3245239683', 0, '2025-05-29 11:08:16', '2025-05-29 11:08:16'),
(419, NULL, 'jeffbrenneman980968@yahoo.com', 'cYlDlrcuKwQN', '3245239683', 0, '2025-05-29 11:08:24', '2025-05-29 11:08:24'),
(420, NULL, 'achaneyxc@gmail.com', 'mObYhKSuOzGas', '2999569211', 0, '2025-05-29 12:54:25', '2025-05-29 12:54:25'),
(421, NULL, 'achaneyxc@gmail.com', 'mObYhKSuOzGas', '2999569211', 0, '2025-05-29 12:54:37', '2025-05-29 12:54:37'),
(422, NULL, 'ambermills1996@yahoo.com', 'fkgjSqLUz', '2551636562', 0, '2025-05-29 18:45:53', '2025-05-29 18:45:53'),
(423, NULL, 'ambermills1996@yahoo.com', 'fkgjSqLUz', '2551636562', 0, '2025-05-29 18:45:59', '2025-05-29 18:45:59'),
(424, 'Salam, qiymətinizi bilmək istədim.', 'yawiviseya67@gmail.com', 'Simonjef', '89787855242', 0, '2025-05-30 11:47:02', '2025-05-30 11:47:02'),
(425, NULL, 'aikensshelby418921@yahoo.com', 'pQGVtRov', '4143875228', 0, '2025-05-30 14:42:01', '2025-05-30 14:42:01'),
(426, NULL, 'aikensshelby418921@yahoo.com', 'pQGVtRov', '4143875228', 0, '2025-05-30 14:42:13', '2025-05-30 14:42:13'),
(427, NULL, 'plaiammx7@gmail.com', 'ZmdLKZNWhy', '9094878625', 0, '2025-05-30 18:44:41', '2025-05-30 18:44:41'),
(428, NULL, 'plaiammx7@gmail.com', 'ZmdLKZNWhy', '9094878625', 0, '2025-05-30 18:44:51', '2025-05-30 18:44:51'),
(429, 'Ciao, volevo sapere il tuo prezzo.', 'yawiviseya67@gmail.com', 'Leejef', '83271942865', 0, '2025-05-30 23:15:51', '2025-05-30 23:15:51'),
(430, NULL, 'aryanaow1985@gmail.com', 'fuvgOqwL', '2844653252', 0, '2025-05-30 23:32:51', '2025-05-30 23:32:51'),
(431, NULL, 'aryanaow1985@gmail.com', 'fuvgOqwL', '2844653252', 0, '2025-05-30 23:32:57', '2025-05-30 23:32:57'),
(432, NULL, 'pkenitp@gmail.com', 'VxyKffaiFd', '3057481250', 0, '2025-05-31 00:16:09', '2025-05-31 00:16:09'),
(433, NULL, 'pkenitp@gmail.com', 'VxyKffaiFd', '3057481250', 0, '2025-05-31 00:16:14', '2025-05-31 00:16:14'),
(434, 'Tired of wasting time searching for businesses? IвЂ™ll extract all the relevant contacts from Google Maps for you! https://telegra.ph/Personalized-Contact-Data-Extraction-from-Google-Maps-10-03 (or telegram: @chamerion)', 'info@silenthillsresort.com', 'Nikky', '82666978678', 0, '2025-05-31 15:46:08', '2025-05-31 15:46:08'),
(435, NULL, 'galleadello@gmail.com', 'EtKrLPRrs', '3307841386', 0, '2025-05-31 22:44:46', '2025-05-31 22:44:46'),
(436, NULL, 'galleadello@gmail.com', 'EtKrLPRrs', '3307841386', 0, '2025-05-31 22:45:03', '2025-05-31 22:45:03'),
(437, NULL, 'karizmabv2001@gmail.com', 'piiXDMsrDTNCw', '4877912505', 0, '2025-06-01 07:07:58', '2025-06-01 07:07:58'),
(438, NULL, 'karizmabv2001@gmail.com', 'piiXDMsrDTNCw', '4877912505', 0, '2025-06-01 07:08:03', '2025-06-01 07:08:03'),
(439, NULL, 'greengiyabw@gmail.com', 'mfaQktYrNM', '3495258534', 0, '2025-06-01 15:26:37', '2025-06-01 15:26:37'),
(440, NULL, 'greengiyabw@gmail.com', 'mfaQktYrNM', '3495258534', 0, '2025-06-01 15:26:46', '2025-06-01 15:26:46'),
(441, NULL, 'pklinen18@gmail.com', 'SYqsMyonkyYDfbF', '4455074552', 0, '2025-06-02 17:05:10', '2025-06-02 17:05:10'),
(442, NULL, 'morenosaffronu26@gmail.com', 'ZGcrdOxqxLbPZ', '4643933013', 0, '2025-06-03 14:29:20', '2025-06-03 14:29:20'),
(443, NULL, 'morenosaffronu26@gmail.com', 'ZGcrdOxqxLbPZ', '4643933013', 0, '2025-06-03 14:29:24', '2025-06-03 14:29:24'),
(444, NULL, 'djettn1984@gmail.com', 'hQHtuVABTDIFA', '9197952533', 0, '2025-06-04 12:32:54', '2025-06-04 12:32:54'),
(445, NULL, 'djettn1984@gmail.com', 'hQHtuVABTDIFA', '9197952533', 0, '2025-06-04 12:32:59', '2025-06-04 12:32:59'),
(446, NULL, 'chavezdjoiwt2@gmail.com', 'GzOlZkaPZ', '2001264001', 0, '2025-06-04 19:03:03', '2025-06-04 19:03:03'),
(447, NULL, 'chavezdjoiwt2@gmail.com', 'GzOlZkaPZ', '2001264001', 0, '2025-06-04 19:03:10', '2025-06-04 19:03:10'),
(448, NULL, 'gregkromwongkon941932@yahoo.com', 'UQAOJzzJPX', '7302581655', 0, '2025-06-04 22:46:28', '2025-06-04 22:46:28'),
(449, NULL, 'gregkromwongkon941932@yahoo.com', 'UQAOJzzJPX', '7302581655', 0, '2025-06-04 22:46:42', '2025-06-04 22:46:42'),
(450, NULL, 'silvestrgev@gmail.com', 'DmxiHiWrShTU', '3264169167', 0, '2025-06-04 23:17:12', '2025-06-04 23:17:12'),
(451, NULL, 'silvestrgev@gmail.com', 'DmxiHiWrShTU', '3264169167', 0, '2025-06-04 23:17:18', '2025-06-04 23:17:18'),
(452, NULL, 'terrellleofrikg1980@gmail.com', 'KIqOFmTqWm', '6275778831', 0, '2025-06-05 12:23:10', '2025-06-05 12:23:10'),
(453, NULL, 'terrellleofrikg1980@gmail.com', 'KIqOFmTqWm', '6275778831', 0, '2025-06-05 12:23:14', '2025-06-05 12:23:14'),
(454, NULL, 'trujihykslk96@gmail.com', 'wdjItZIYgbyGXD', '4156051265', 0, '2025-06-05 17:21:31', '2025-06-05 17:21:31'),
(455, NULL, 'trujihykslk96@gmail.com', 'wdjItZIYgbyGXD', '4156051265', 0, '2025-06-05 17:21:42', '2025-06-05 17:21:42'),
(456, NULL, 'rskinnert1986@gmail.com', 'ShSpzqtiLjDd', '7889828551', 0, '2025-06-06 18:44:57', '2025-06-06 18:44:57'),
(457, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.net', 'register@escmb.com', 'Search Engine Index', '494310840', 0, '2025-06-07 05:09:41', '2025-06-07 05:09:41'),
(458, NULL, 'diklanbushq2004@gmail.com', 'NnbhBFXkpauq', '3732023698', 0, '2025-06-07 15:18:42', '2025-06-07 15:18:42'),
(459, NULL, 'diklanbushq2004@gmail.com', 'NnbhBFXkpauq', '3732023698', 0, '2025-06-07 15:18:46', '2025-06-07 15:18:46'),
(460, NULL, 'petersmarivonntu27@gmail.com', 'jIGCychZL', '8492781426', 0, '2025-06-08 05:47:03', '2025-06-08 05:47:03'),
(461, NULL, 'petersmarivonntu27@gmail.com', 'jIGCychZL', '8492781426', 0, '2025-06-08 05:47:08', '2025-06-08 05:47:08'),
(462, NULL, 'mignocalg1981@gmail.com', 'LeiHgKcVNkauIel', '8965509071', 0, '2025-06-08 09:43:21', '2025-06-08 09:43:21'),
(463, NULL, 'mignocalg1981@gmail.com', 'LeiHgKcVNkauIel', '8965509071', 0, '2025-06-08 09:43:26', '2025-06-08 09:43:26'),
(464, NULL, 'gbernadettl19@gmail.com', 'yPflioylieq', '5525317893', 0, '2025-06-08 18:19:52', '2025-06-08 18:19:52'),
(465, NULL, 'gbernadettl19@gmail.com', 'yPflioylieq', '5525317893', 0, '2025-06-08 18:19:57', '2025-06-08 18:19:57'),
(466, NULL, 'bookerzybinyh5@gmail.com', 'QEwnouqUacweUL', '4726046769', 0, '2025-06-08 20:11:42', '2025-06-08 20:11:42'),
(467, NULL, 'bookerzybinyh5@gmail.com', 'QEwnouqUacweUL', '4726046769', 0, '2025-06-08 20:11:51', '2025-06-08 20:11:51'),
(468, 'Szia, meg akartam tudni az árát.', 'zekisuquc419@gmail.com', 'Leejef', '84644421577', 0, '2025-06-09 09:55:30', '2025-06-09 09:55:30'),
(469, NULL, 'michaelmenchaca44597@yahoo.com', 'FpLSpwYJmwWT', '5455946753', 0, '2025-06-09 14:55:42', '2025-06-09 14:55:42'),
(470, NULL, 'michaelmenchaca44597@yahoo.com', 'FpLSpwYJmwWT', '5455946753', 0, '2025-06-09 14:55:48', '2025-06-09 14:55:48'),
(471, NULL, 'chowdhuryperis276667@yahoo.com', 'DutoFBroMCo', '5707559098', 0, '2025-06-09 15:57:39', '2025-06-09 15:57:39'),
(472, NULL, 'chowdhuryperis276667@yahoo.com', 'DutoFBroMCo', '5707559098', 0, '2025-06-09 15:57:48', '2025-06-09 15:57:48'),
(473, NULL, 'martinezdawn611534@yahoo.com', 'gWxsFKye', '8824738948', 0, '2025-06-09 23:54:44', '2025-06-09 23:54:44'),
(474, NULL, 'martinezdawn611534@yahoo.com', 'gWxsFKye', '8824738948', 0, '2025-06-09 23:54:48', '2025-06-09 23:54:48'),
(475, NULL, 'rayrenitai@gmail.com', 'pHdLUIYaJTTO', '5084314242', 0, '2025-06-10 14:30:24', '2025-06-10 14:30:24'),
(476, NULL, 'rayrenitai@gmail.com', 'pHdLUIYaJTTO', '5084314242', 0, '2025-06-10 14:30:29', '2025-06-10 14:30:29'),
(477, 'Hi, roeddwn i eisiau gwybod eich pris.', 'yawiviseya67@gmail.com', 'Simonjef', '82942541465', 0, '2025-06-10 14:54:18', '2025-06-10 14:54:18'),
(478, NULL, 'baxtervitnei@gmail.com', 'olFGruSgSRI', '6597325888', 0, '2025-06-11 03:32:37', '2025-06-11 03:32:37'),
(479, NULL, 'baxtervitnei@gmail.com', 'olFGruSgSRI', '6597325888', 0, '2025-06-11 03:32:41', '2025-06-11 03:32:41'),
(480, NULL, 'payfigug@gmail.com', 'BfPuBDoT', '4074005184', 0, '2025-06-11 10:12:33', '2025-06-11 10:12:33'),
(481, NULL, 'payfigug@gmail.com', 'BfPuBDoT', '4074005184', 0, '2025-06-11 10:12:40', '2025-06-11 10:12:40'),
(482, 'Gwhduwdjiwhduwh uhiwdjiwjdeufhu jikodwfiewfiwjdjw jidwjosqdijwifi jiwdowidqoiowufeugewi uiwjdiwurfuwyruewiai fwhuwhwhfuwhduwijdw wolf-station.com', 'nomin.momin+294b1@mail.ru', 'DarrellTisse', '89299416339', 0, '2025-06-11 15:11:16', '2025-06-11 15:11:16'),
(483, NULL, 'cherryblanch8@gmail.com', 'egPdfNPNI', '6082423337', 0, '2025-06-11 17:26:49', '2025-06-11 17:26:49'),
(484, NULL, 'cherryblanch8@gmail.com', 'egPdfNPNI', '6082423337', 0, '2025-06-11 17:26:54', '2025-06-11 17:26:54'),
(485, NULL, 'lindsiduranl@gmail.com', 'ilLBQPyYts', '4598786665', 0, '2025-06-11 17:58:27', '2025-06-11 17:58:27'),
(486, NULL, 'lindsiduranl@gmail.com', 'ilLBQPyYts', '4598786665', 0, '2025-06-11 17:58:36', '2025-06-11 17:58:36'),
(487, NULL, 'rhinnad2004@gmail.com', 'OGRqlvrCU', '5391081490', 0, '2025-06-12 00:53:45', '2025-06-12 00:53:45'),
(488, NULL, 'rhinnad2004@gmail.com', 'OGRqlvrCU', '5391081490', 0, '2025-06-12 00:53:49', '2025-06-12 00:53:49'),
(489, NULL, 'cruzhannah1983@yahoo.com', 'feBgBRyoWl', '3097421112', 0, '2025-06-12 03:22:29', '2025-06-12 03:22:29'),
(490, NULL, 'cruzhannah1983@yahoo.com', 'feBgBRyoWl', '3097421112', 0, '2025-06-12 03:22:35', '2025-06-12 03:22:35'),
(491, NULL, 'trinawilliams445979@yahoo.com', 'oJbKqSZUh', '8126420539', 0, '2025-06-12 04:30:11', '2025-06-12 04:30:11'),
(492, NULL, 'trinawilliams445979@yahoo.com', 'oJbKqSZUh', '8126420539', 0, '2025-06-12 04:30:15', '2025-06-12 04:30:15'),
(493, NULL, 'lyonsrenitav3@gmail.com', 'OCxLPXCb', '6068292495', 0, '2025-06-12 11:42:24', '2025-06-12 11:42:24'),
(494, NULL, 'lyonsrenitav3@gmail.com', 'OCxLPXCb', '6068292495', 0, '2025-06-12 11:42:31', '2025-06-12 11:42:31'),
(495, NULL, 'bradydjakalain64@gmail.com', 'gZendXwQ', '4021525418', 0, '2025-06-12 11:52:42', '2025-06-12 11:52:42'),
(496, NULL, 'bradydjakalain64@gmail.com', 'gZendXwQ', '4021525418', 0, '2025-06-12 11:52:48', '2025-06-12 11:52:48'),
(497, NULL, 'bettiwrightv@gmail.com', 'WHIvdLOsyIUYOV', '9617282126', 0, '2025-06-12 14:08:59', '2025-06-12 14:08:59'),
(498, NULL, 'bettiwrightv@gmail.com', 'WHIvdLOsyIUYOV', '9617282126', 0, '2025-06-12 14:09:04', '2025-06-12 14:09:04'),
(499, 'Hi, მინდოდა ვიცოდე თქვენი ფასი.', 'yawiviseya67@gmail.com', 'Charliejef', '82462164529', 0, '2025-06-12 18:47:28', '2025-06-12 18:47:28'),
(500, NULL, 'currykimberlaya1986@gmail.com', 'JBtSDQlKYAgn', '9424408714', 0, '2025-06-13 15:07:13', '2025-06-13 15:07:13'),
(501, NULL, 'currykimberlaya1986@gmail.com', 'JBtSDQlKYAgn', '9424408714', 0, '2025-06-13 15:07:19', '2025-06-13 15:07:19'),
(502, NULL, 'rioklein44@gmail.com', 'jcHdxOOmcsqJq', '6114136243', 0, '2025-06-13 17:21:30', '2025-06-13 17:21:30'),
(503, NULL, 'rioklein44@gmail.com', 'jcHdxOOmcsqJq', '6114136243', 0, '2025-06-13 17:21:37', '2025-06-13 17:21:37'),
(504, 'I came across your website and wanted to offer something that might help. We\'re currently sending free web traffic to site owners — no signup or payment required.\r\nhttps://freewebsitetrafficforever.top', 'ze5kh4@vcvspa.com', 'Leora Varley', '782610528', 0, '2025-06-13 21:15:44', '2025-06-13 21:15:44'),
(505, 'Dia duit, theastaigh uaim do phraghas a fháil.', 'zekisuquc419@gmail.com', 'Leejef', '86845961224', 0, '2025-06-14 00:30:04', '2025-06-14 00:30:04'),
(506, 'Hi, roeddwn i eisiau gwybod eich pris.', 'yawiviseya67@gmail.com', 'Simonjef', '86365346779', 0, '2025-06-14 03:14:20', '2025-06-14 03:14:20'),
(507, 'Ola, quería saber o seu prezo.', 'yawiviseya67@gmail.com', 'Charliejef', '82282216687', 0, '2025-06-15 03:56:36', '2025-06-15 03:56:36'),
(508, 'PawSafer™ Can Safely Trim Your Dog\'S Nails In No Time From Home.\r\n\r\nGet it while it\'s still 50% OFF + FREE Shipping\r\n\r\nBuy here: https://pawtrim.shop\r\n \r\nMany Thanks, \r\n \r\nMayra', 'info@wolf-station.com', 'Mayra Fairley', '7081659845', 0, '2025-06-16 16:00:41', '2025-06-16 16:00:41'),
(509, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.info/', 'submissions@searchindex.site', 'Search Engine Index', '30603173', 0, '2025-06-17 07:05:36', '2025-06-17 07:05:36'),
(510, 'Прывітанне, я хацеў даведацца Ваш прайс.', 'yawiviseya67@gmail.com', 'Simonjef', '86986867427', 0, '2025-06-17 08:22:50', '2025-06-17 08:22:50'),
(511, NULL, 'lindenbxz@gmail.com', 'MFmmIokOLFVdF', '3791942517', 0, '2025-06-17 19:02:35', '2025-06-17 19:02:35'),
(512, NULL, 'lindenbxz@gmail.com', 'MFmmIokOLFVdF', '3791942517', 0, '2025-06-17 19:02:47', '2025-06-17 19:02:47'),
(513, NULL, 'valentineherevardei@gmail.com', 'xAawADvLU', '2241903136', 0, '2025-06-18 06:45:36', '2025-06-18 06:45:36'),
(514, NULL, 'valentineherevardei@gmail.com', 'xAawADvLU', '2241903136', 0, '2025-06-18 06:45:40', '2025-06-18 06:45:40'),
(515, NULL, 'espinozadjadin4@gmail.com', 'mYsSXRwFTNwv', '9963728126', 0, '2025-06-18 07:35:52', '2025-06-18 07:35:52'),
(516, NULL, 'espinozadjadin4@gmail.com', 'mYsSXRwFTNwv', '9963728126', 0, '2025-06-18 07:35:58', '2025-06-18 07:35:58'),
(517, NULL, 'lmcmahonpe1993@gmail.com', 'TotOilOOJGjz', '3961114578', 0, '2025-06-18 11:23:02', '2025-06-18 11:23:02'),
(518, NULL, 'lmcmahonpe1993@gmail.com', 'TotOilOOJGjz', '3961114578', 0, '2025-06-18 11:23:07', '2025-06-18 11:23:07'),
(519, NULL, 'skilae1991@gmail.com', 'WyGbIQuBRsR', '8658440056', 0, '2025-06-18 12:35:15', '2025-06-18 12:35:15'),
(520, NULL, 'skilae1991@gmail.com', 'WyGbIQuBRsR', '8658440056', 0, '2025-06-18 12:35:22', '2025-06-18 12:35:22'),
(521, NULL, 'anneiguep53@gmail.com', 'iAYbCeFFGLlpmc', '2033533138', 0, '2025-06-19 02:11:18', '2025-06-19 02:11:18'),
(522, NULL, 'oakleyjim670391@yahoo.com', 'OjazRzwB', '3555538419', 0, '2025-06-19 05:38:40', '2025-06-19 05:38:40'),
(523, NULL, 'oakleyjim670391@yahoo.com', 'OjazRzwB', '3555538419', 0, '2025-06-19 05:38:44', '2025-06-19 05:38:44'),
(524, 'Hola, volia saber el seu preu.', 'yawiviseya67@gmail.com', 'Leejef', '88719915885', 0, '2025-06-19 05:57:20', '2025-06-19 05:57:20'),
(525, NULL, 'reinoldfloydyy18@gmail.com', 'cOzpvYZA', '5328693002', 0, '2025-06-19 13:27:37', '2025-06-19 13:27:37'),
(526, NULL, 'reinoldfloydyy18@gmail.com', 'cOzpvYZA', '5328693002', 0, '2025-06-19 13:27:41', '2025-06-19 13:27:41'),
(527, NULL, 'yolmcculloughag@gmail.com', 'vHVAToasnY', '8755505425', 0, '2025-06-20 15:21:19', '2025-06-20 15:21:19'),
(528, 'Salam, qiymətinizi bilmək istədim.', 'dinanikolskaya99@gmail.com', 'Leejef', '85814459786', 0, '2025-06-20 22:21:29', '2025-06-20 22:21:29'),
(529, NULL, 'djessikachaney@gmail.com', 'AqFvhvvCr', '3922176381', 0, '2025-06-21 00:13:43', '2025-06-21 00:13:43'),
(530, NULL, 'djessikachaney@gmail.com', 'AqFvhvvCr', '3922176381', 0, '2025-06-21 00:13:47', '2025-06-21 00:13:47'),
(531, '1syavf', 'pazapz@mailbox.in.ua', 'pazapz@mailbox.in.ua', '* * * Unlock Free Spins Today: https://www.motorolapromociones2.com/index.php?lj1b9s * * * hs=fef6ac9a335b95a21cb0139f99c010e7* ххх*', 0, '2025-06-21 08:55:42', '2025-06-21 08:55:42'),
(532, '1syavf', 'pazapz@mailbox.in.ua', 'pazapz@mailbox.in.ua', '* * * <a href=\"https://www.motorolapromociones2.com/index.php?lj1b9s\">Claim Free iPhone 16</a> * * * hs=fef6ac9a335b95a21cb0139f99c010e7* ххх*', 0, '2025-06-21 08:55:49', '2025-06-21 08:55:49'),
(533, NULL, 'vknappr9@gmail.com', 'duAMSpiDnxGl', '6558846187', 0, '2025-06-22 08:17:44', '2025-06-22 08:17:44'),
(534, NULL, 'vknappr9@gmail.com', 'duAMSpiDnxGl', '6558846187', 0, '2025-06-22 08:17:50', '2025-06-22 08:17:50'),
(535, NULL, 'baiosteve226187@yahoo.com', 'vWGJMuScHSYV', '9322800993', 0, '2025-06-22 16:46:13', '2025-06-22 16:46:13'),
(536, NULL, 'baiosteve226187@yahoo.com', 'vWGJMuScHSYV', '9322800993', 0, '2025-06-22 16:46:17', '2025-06-22 16:46:17'),
(537, NULL, 'lucasabegeilr@gmail.com', 'MjHcxzXRvgO', '8763475175', 0, '2025-06-23 02:57:10', '2025-06-23 02:57:10'),
(538, NULL, 'lucasabegeilr@gmail.com', 'MjHcxzXRvgO', '8763475175', 0, '2025-06-23 02:57:16', '2025-06-23 02:57:16'),
(539, NULL, 'nortonseftone45@gmail.com', 'LFrsyFwmMHC', '9546411086', 0, '2025-06-23 15:08:43', '2025-06-23 15:08:43'),
(540, NULL, 'nortonseftone45@gmail.com', 'LFrsyFwmMHC', '9546411086', 0, '2025-06-23 15:08:49', '2025-06-23 15:08:49'),
(541, NULL, 'faelee1985@gmail.com', 'teskEFMWgRvBE', '8149788813', 0, '2025-06-23 23:36:36', '2025-06-23 23:36:36'),
(542, NULL, 'vikiisk29@gmail.com', 'CFWAVNlzXqsJJkF', '2410068436', 0, '2025-06-24 02:39:32', '2025-06-24 02:39:32'),
(543, NULL, 'vikiisk29@gmail.com', 'CFWAVNlzXqsJJkF', '2410068436', 0, '2025-06-24 02:39:39', '2025-06-24 02:39:39'),
(544, NULL, 'farleishea@gmail.com', 'kQWclAESwdISw', '5405096969', 0, '2025-06-24 16:01:13', '2025-06-24 16:01:13'),
(545, NULL, 'farleishea@gmail.com', 'kQWclAESwdISw', '5405096969', 0, '2025-06-24 16:01:17', '2025-06-24 16:01:17'),
(546, NULL, 'walshelsbetmt1982@gmail.com', 'wRoYGDtCkt', '9582443101', 0, '2025-06-24 16:06:02', '2025-06-24 16:06:02'),
(547, NULL, 'walshelsbetmt1982@gmail.com', 'wRoYGDtCkt', '9582443101', 0, '2025-06-24 16:06:08', '2025-06-24 16:06:08'),
(548, NULL, 'cdjadinhc5@gmail.com', 'bZtuMxGpIPzoN', '6404846659', 0, '2025-06-25 07:57:12', '2025-06-25 07:57:12'),
(549, NULL, 'cdjadinhc5@gmail.com', 'bZtuMxGpIPzoN', '6404846659', 0, '2025-06-25 07:57:17', '2025-06-25 07:57:17'),
(550, NULL, 'maloneelissaw1984@gmail.com', 'UKpvbIKDldmpheX', '4713043261', 0, '2025-06-25 08:50:43', '2025-06-25 08:50:43'),
(551, NULL, 'maloneelissaw1984@gmail.com', 'UKpvbIKDldmpheX', '4713043261', 0, '2025-06-25 08:50:50', '2025-06-25 08:50:50'),
(552, 'Sveiki, es gribēju zināt savu cenu.', 'yawiviseya67@gmail.com', 'Leejef', '82659337419', 0, '2025-06-25 08:55:21', '2025-06-25 08:55:21'),
(553, NULL, 'mariysflemingh38@gmail.com', 'zrNEzHtAy', '7659467456', 0, '2025-06-25 13:23:28', '2025-06-25 13:23:28'),
(554, NULL, 'mariysflemingh38@gmail.com', 'zrNEzHtAy', '7659467456', 0, '2025-06-25 13:23:34', '2025-06-25 13:23:34'),
(555, NULL, 'eroachh21@gmail.com', 'BxazmdqXcYrYFN', '7069930337', 0, '2025-06-26 14:55:47', '2025-06-26 14:55:47'),
(556, NULL, 'eroachh21@gmail.com', 'BxazmdqXcYrYFN', '7069930337', 0, '2025-06-26 14:55:53', '2025-06-26 14:55:53'),
(557, 'URGENT MESSAGE! IMPORTANT! YOUR $199,285.59 WILL BE GONE SOON! https://script.google.com/macros/s/AKfycbwfhL7NviAisH7I35JZs00Rg0p0PJeRPSJkixJjecyTRQ7BF7wsQsaVoTeabljqvyj6EQ/exec/2w2i6j2o/4r5t/q/ay/2r9b6d3w/7c6d/4/ly/8r0m9f1e/3z9f/7/l7', 'raybaby187@hotmail.com', 'Terencenax', '84878648812', 0, '2025-06-26 19:41:03', '2025-06-26 19:41:03'),
(558, 'URGENT MESSAGE! IMPORTANT! YOUR $199,285.59 WILL BE GONE SOON! https://script.google.com/macros/s/AKfycbwfhL7NviAisH7I35JZs00Rg0p0PJeRPSJkixJjecyTRQ7BF7wsQsaVoTeabljqvyj6EQ/exec/2w2i6j2o/4r5t/q/ay/2r9b6d3w/7c6d/4/ly/8r0m9f1e/3z9f/7/l7', 'raybaby187@hotmail.com', 'Terencenax', '89491881525', 0, '2025-06-26 19:41:05', '2025-06-26 19:41:05'),
(559, 'URGENT MESSAGE! IMPORTANT! YOUR $199,285.59 WILL BE GONE SOON! https://script.google.com/macros/s/AKfycbwfhL7NviAisH7I35JZs00Rg0p0PJeRPSJkixJjecyTRQ7BF7wsQsaVoTeabljqvyj6EQ/exec/2w2i6j2o/4r5t/q/ay/2r9b6d3w/7c6d/4/ly/8r0m9f1e/3z9f/7/l7', 'raybaby187@hotmail.com', 'Terencenax', '83417633296', 0, '2025-06-26 19:41:06', '2025-06-26 19:41:06'),
(560, 'URGENT MESSAGE! IMPORTANT! YOUR $199,285.59 WILL BE GONE SOON! https://script.google.com/macros/s/AKfycbwfhL7NviAisH7I35JZs00Rg0p0PJeRPSJkixJjecyTRQ7BF7wsQsaVoTeabljqvyj6EQ/exec/2w2i6j2o/4r5t/q/ay/2r9b6d3w/7c6d/4/ly/8r0m9f1e/3z9f/7/l7', 'raybaby187@hotmail.com', 'Terencenax', '87561669771', 0, '2025-06-26 19:41:07', '2025-06-26 19:41:07'),
(561, 'URGENT MESSAGE! IMPORTANT! YOUR $199,285.59 WILL BE GONE SOON! https://script.google.com/macros/s/AKfycbwfhL7NviAisH7I35JZs00Rg0p0PJeRPSJkixJjecyTRQ7BF7wsQsaVoTeabljqvyj6EQ/exec/2w2i6j2o/4r5t/q/ay/2r9b6d3w/7c6d/4/ly/8r0m9f1e/3z9f/7/l7', 'raybaby187@hotmail.com', 'Terencenax', '86241111372', 0, '2025-06-26 19:41:10', '2025-06-26 19:41:10'),
(562, NULL, 'alfsqi79@gmail.com', 'qzMlQmXetaZ', '2863817132', 0, '2025-06-27 03:35:05', '2025-06-27 03:35:05'),
(563, NULL, 'alfsqi79@gmail.com', 'qzMlQmXetaZ', '2863817132', 0, '2025-06-27 03:35:10', '2025-06-27 03:35:10'),
(564, 'Hello,\r\n\r\nfor your website do be displayed in searches your domain needs to be indexed in the Google Search Index.\r\n\r\nTo add your domain to Google Search Index now, please visit \r\n\r\nhttps://SearchRegister.net', 'register@escmb.com', 'Search Engine Index', '4187855229', 0, '2025-06-27 05:33:34', '2025-06-27 05:33:34'),
(565, NULL, 'mreite7@gmail.com', 'PMccSUMSQ', '2234327919', 0, '2025-06-28 03:09:39', '2025-06-28 03:09:39'),
(566, NULL, 'mreite7@gmail.com', 'PMccSUMSQ', '2234327919', 0, '2025-06-28 03:09:45', '2025-06-28 03:09:45'),
(567, 'Kaixo, zure prezioa jakin nahi nuen.', 'yawiviseya67@gmail.com', 'Simonjef', '83567354921', 0, '2025-06-28 05:16:10', '2025-06-28 05:16:10'),
(568, NULL, 'levesimoray705@gmail.com', 'hgooyRlUrHwgfx', '2651212793', 0, '2025-06-28 14:46:26', '2025-06-28 14:46:26'),
(569, NULL, 'levesimoray705@gmail.com', 'hgooyRlUrHwgfx', '2651212793', 0, '2025-06-28 14:46:34', '2025-06-28 14:46:34'),
(570, 'IMPORTANT MESSAGE! $199,075.54 WITHDRAWAL ENDING – SECURE NOW! https://script.google.com/macros/s/AKfycbzpWPXRH3qwWMWTP-y4w8HmhFPDcm4jObOCQVNi0tjlkBG7qkJLyoQc0KRJi0smmmqK/exec/0r8i9j3e/4r6m/0/p1/9e1y6d2r/7m6m/d/qe/5e5m0a4o/6y0y/z/o1', 'rajivganghas62@gmail.com', 'Terencenax', '89357845712', 0, '2025-06-28 19:36:16', '2025-06-28 19:36:16'),
(571, 'IMPORTANT MESSAGE! $199,075.54 WITHDRAWAL ENDING – SECURE NOW! https://script.google.com/macros/s/AKfycbzpWPXRH3qwWMWTP-y4w8HmhFPDcm4jObOCQVNi0tjlkBG7qkJLyoQc0KRJi0smmmqK/exec/0r8i9j3e/4r6m/0/p1/9e1y6d2r/7m6m/d/qe/5e5m0a4o/6y0y/z/o1', 'rajivganghas62@gmail.com', 'Terencenax', '84532226868', 0, '2025-06-28 19:36:17', '2025-06-28 19:36:17'),
(572, 'IMPORTANT MESSAGE! $199,075.54 WITHDRAWAL ENDING – SECURE NOW! https://script.google.com/macros/s/AKfycbzpWPXRH3qwWMWTP-y4w8HmhFPDcm4jObOCQVNi0tjlkBG7qkJLyoQc0KRJi0smmmqK/exec/0r8i9j3e/4r6m/0/p1/9e1y6d2r/7m6m/d/qe/5e5m0a4o/6y0y/z/o1', 'rajivganghas62@gmail.com', 'Terencenax', '85577366562', 0, '2025-06-28 19:36:18', '2025-06-28 19:36:18'),
(573, 'IMPORTANT MESSAGE! $199,075.54 WITHDRAWAL ENDING – SECURE NOW! https://script.google.com/macros/s/AKfycbzpWPXRH3qwWMWTP-y4w8HmhFPDcm4jObOCQVNi0tjlkBG7qkJLyoQc0KRJi0smmmqK/exec/0r8i9j3e/4r6m/0/p1/9e1y6d2r/7m6m/d/qe/5e5m0a4o/6y0y/z/o1', 'rajivganghas62@gmail.com', 'Terencenax', '81487384459', 0, '2025-06-28 19:36:19', '2025-06-28 19:36:19'),
(574, 'IMPORTANT MESSAGE! $199,075.54 WITHDRAWAL ENDING – SECURE NOW! https://script.google.com/macros/s/AKfycbzpWPXRH3qwWMWTP-y4w8HmhFPDcm4jObOCQVNi0tjlkBG7qkJLyoQc0KRJi0smmmqK/exec/0r8i9j3e/4r6m/0/p1/9e1y6d2r/7m6m/d/qe/5e5m0a4o/6y0y/z/o1', 'rajivganghas62@gmail.com', 'Terencenax', '85633846455', 0, '2025-06-28 19:36:20', '2025-06-28 19:36:20'),
(575, NULL, 'rskinnerpq10@gmail.com', 'yHNaVIFej', '5505214492', 0, '2025-06-29 04:06:17', '2025-06-29 04:06:17'),
(576, NULL, 'rskinnerpq10@gmail.com', 'yHNaVIFej', '5505214492', 0, '2025-06-29 04:06:24', '2025-06-29 04:06:24'),
(577, NULL, 'archeamodj29@gmail.com', 'FvHrkiXxCadEiSY', '9048572407', 0, '2025-06-29 11:47:28', '2025-06-29 11:47:28'),
(578, NULL, 'archeamodj29@gmail.com', 'FvHrkiXxCadEiSY', '9048572407', 0, '2025-06-29 11:47:32', '2025-06-29 11:47:32'),
(579, NULL, 'eidenrobeo2@gmail.com', 'gamdGIuAQ', '6539078445', 0, '2025-06-29 15:53:34', '2025-06-29 15:53:34'),
(580, NULL, 'eidenrobeo2@gmail.com', 'gamdGIuAQ', '6539078445', 0, '2025-06-29 15:53:38', '2025-06-29 15:53:38'),
(581, 'IMPORTANT! $199,845.19 WAITING – CLICK TO CLAIM! https://script.google.com/macros/s/AKfycbxLWYkezGpBVYnqov_P9Ova_Vypdmj6SdEmYrbrm3k-_FMFcD1_8uZeIxlfc-yk9hLwoA/exec/9a2n0g3i/4q8d/j/di/5s3u8k2r/5u6d/c/vi/8x6i9s2q/6v5g/v/d3', 'armandoziorio@gmail.com', 'Terencenax', '85458386179', 0, '2025-07-01 06:17:06', '2025-07-01 06:17:06'),
(582, 'IMPORTANT! $199,845.19 WAITING – CLICK TO CLAIM! https://script.google.com/macros/s/AKfycbxLWYkezGpBVYnqov_P9Ova_Vypdmj6SdEmYrbrm3k-_FMFcD1_8uZeIxlfc-yk9hLwoA/exec/9a2n0g3i/4q8d/j/di/5s3u8k2r/5u6d/c/vi/8x6i9s2q/6v5g/v/d3', 'armandoziorio@gmail.com', 'Terencenax', '84612361334', 0, '2025-07-01 06:17:07', '2025-07-01 06:17:07'),
(583, 'IMPORTANT! $199,845.19 WAITING – CLICK TO CLAIM! https://script.google.com/macros/s/AKfycbxLWYkezGpBVYnqov_P9Ova_Vypdmj6SdEmYrbrm3k-_FMFcD1_8uZeIxlfc-yk9hLwoA/exec/9a2n0g3i/4q8d/j/di/5s3u8k2r/5u6d/c/vi/8x6i9s2q/6v5g/v/d3', 'armandoziorio@gmail.com', 'Terencenax', '82839996156', 0, '2025-07-01 06:17:08', '2025-07-01 06:17:08'),
(584, 'IMPORTANT! $199,845.19 WAITING – CLICK TO CLAIM! https://script.google.com/macros/s/AKfycbxLWYkezGpBVYnqov_P9Ova_Vypdmj6SdEmYrbrm3k-_FMFcD1_8uZeIxlfc-yk9hLwoA/exec/9a2n0g3i/4q8d/j/di/5s3u8k2r/5u6d/c/vi/8x6i9s2q/6v5g/v/d3', 'armandoziorio@gmail.com', 'Terencenax', '85269886496', 0, '2025-07-01 06:17:09', '2025-07-01 06:17:09'),
(585, 'IMPORTANT! $199,845.19 WAITING – CLICK TO CLAIM! https://script.google.com/macros/s/AKfycbxLWYkezGpBVYnqov_P9Ova_Vypdmj6SdEmYrbrm3k-_FMFcD1_8uZeIxlfc-yk9hLwoA/exec/9a2n0g3i/4q8d/j/di/5s3u8k2r/5u6d/c/vi/8x6i9s2q/6v5g/v/d3', 'armandoziorio@gmail.com', 'Terencenax', '89255529299', 0, '2025-07-01 06:17:12', '2025-07-01 06:17:12'),
(586, 'Veritatis quam delen', 'resy@mailinator.com', 'buwepo@mailinator.com', '29', 0, '2025-11-24 10:25:42', '2025-11-24 10:25:42');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(2, '2019_08_19_000000_create_failed_jobs_table', 1),
(3, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(4, '2024_02_26_120350_create_settings_table', 1),
(5, '2024_02_26_120351_create_languages_table', 1),
(6, '2024_02_26_120353_create_sellers_table', 1),
(7, '2024_02_26_120354_create_admins_table', 1),
(8, '2024_02_26_120355_create_users_table', 1),
(9, '2024_02_26_120615_create_homes_table', 1),
(10, '2024_02_26_120635_create_cats_table', 1),
(11, '2024_02_26_120709_create_babs_table', 1),
(12, '2024_02_26_120739_create_brands_table', 1),
(13, '2024_02_26_120750_create_posts_table', 1),
(14, '2024_02_26_120751_create_post_cons_table', 1),
(15, '2024_02_26_120752_create_post_con_ins_table', 1),
(16, '2024_02_26_120802_create_offars_table', 1),
(17, '2024_02_26_120812_create_offers_cons_table', 1),
(18, '2024_02_26_120828_create_coments_table', 1),
(19, '2024_02_26_120837_create_likes_table', 1),
(20, '2024_02_26_121332_create_carts_table', 1),
(21, '2024_02_26_121353_create_blogseos_table', 1),
(22, '2024_02_26_121934_create_orders_table', 1),
(23, '2024_02_26_121935_create_order_cons_table', 1),
(24, '2024_02_26_121942_create_shippings_table', 1),
(25, '2024_02_27_121000_create_addresses_table', 1),
(26, '2024_02_29_143527_create_currencies_table', 2),
(27, '2024_03_13_225550_create_coupons_table', 3),
(28, '2024_03_13_225559_create_points_table', 3),
(29, '2024_03_21_000417_create_chats_table', 4),
(30, '2024_03_21_000657_create_chat_cons_table', 5),
(31, '2024_03_26_223313_create_collections_table', 6),
(32, '2024_03_26_223331_create_collection_cons_table', 6),
(33, '2024_04_21_150247_create_plans_table', 7),
(34, '2024_04_23_160419_create_request_promotions_table', 8),
(35, '2024_04_23_170140_create_promotions_table', 9),
(36, '2024_04_30_103918_create_cart_cons_table', 10),
(37, '2024_05_04_140634_create_massages_table', 11),
(38, '2024_11_19_105156_create_bannars_table', 12),
(39, '2024_11_19_143541_create_imgposts_table', 13),
(40, '2025_11_15_160611_create_sessions_table', 14),
(41, '2025_11_15_160748_create_cache_table', 15),
(42, '2024_02_12_170000_add_options_to_carts_table', 16),
(43, '2026_02_12_174829_add_options_to_order_cons_table', 16),
(44, '2026_02_12_180606_add_order_number_to_orders_table', 16),
(45, '2026_02_13_023216_add_img_pay_to_orders_table', 16),
(46, '2026_02_13_090500_add_type_to_coupons_table', 16),
(47, '2026_02_13_100310_add_delivery_file_column_v2', 16),
(48, '2026_02_13_101004_add_delivery_file_to_order_cons', 16),
(49, '2026_02_13_101048_add_delivery_file_column_final', 16),
(50, '2026_02_13_101120_v3_add_delivery_file_column', 16),
(51, '2026_02_13_111048_add_delivery_file_column_final_v4', 16),
(52, '2026_02_13_115334_add_phone_column_to_orders_table', 16),
(53, '2026_02_13_125149_add_sales_count_to_posts_table', 16),
(54, '2026_02_14_000000_add_session_id_to_carts_table', 17),
(55, '2026_02_14_063600_add_missing_columns_to_homes_table', 18),
(56, '2026_02_14_191837_make_user_id_nullable_in_carts_table', 19),
(57, '2026_02_16_205414_add_missing_columns_to_orders', 20),
(58, '2026_02_17_005519_add_delivery_file_to_order_cons_table', 21),
(59, '2026_02_18_000001_add_is_best_seller_to_posts_table', 21),
(60, '2026_02_19_234500_add_conditional_columns_to_post_options_table', 22),
(61, '2026_02_19_235500_change_type_to_string_in_post_options_table', 22),
(62, '2026_02_20_062000_create_product_vitals_table', 22),
(63, '2026_02_20_064717_add_parent_value_to_product_vitals', 22),
(64, '2026_02_21_012207_add_invoice_file_to_orders_table', 22);

-- --------------------------------------------------------

--
-- Table structure for table `offars`
--

DROP TABLE IF EXISTS `offars`;
CREATE TABLE `offars` (
  `offar_id` bigint(20) UNSIGNED NOT NULL,
  `cat_id` bigint(20) UNSIGNED NOT NULL,
  `bab_id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `describe` text DEFAULT NULL,
  `kyword` longtext DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `text` longtext DEFAULT NULL,
  `cost` varchar(255) DEFAULT NULL,
  `le` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `shoo` varchar(255) DEFAULT NULL,
  `instok` varchar(255) DEFAULT NULL,
  `updated` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `offars`
--

INSERT INTO `offars` (`offar_id`, `cat_id`, `bab_id`, `brand_id`, `title`, `describe`, `kyword`, `name`, `text`, `cost`, `le`, `url`, `img`, `shoo`, `instok`, `updated`, `created_at`, `updated_at`) VALUES
(2, 2, 33, NULL, 'new  new  new  new  new  new  new  new  new  new  new  new  new  new', 'new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new  new', 'new', 'new', 'new', NULL, NULL, 'new', NULL, '0', '0', '1743026487', '2024-05-04 11:33:34', '2025-03-27 07:01:27');

-- --------------------------------------------------------

--
-- Table structure for table `offers_cons`
--

DROP TABLE IF EXISTS `offers_cons`;
CREATE TABLE `offers_cons` (
  `offers_con` bigint(20) UNSIGNED NOT NULL,
  `offar_id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `post_con_in_id` bigint(20) UNSIGNED NOT NULL,
  `add` varchar(255) DEFAULT NULL,
  `cost` varchar(255) DEFAULT NULL,
  `le` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

DROP TABLE IF EXISTS `options`;
CREATE TABLE `options` (
  `option_id` bigint(20) NOT NULL,
  `select_id` int(10) DEFAULT NULL,
  `name` varchar(250) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `shoo` int(10) DEFAULT NULL,
  `instok` int(10) DEFAULT NULL,
  `updated` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`option_id`, `select_id`, `name`, `shoo`, `instok`, `updated`, `updated_at`, `created_at`) VALUES
(1, 1, 'ziad', 1, 1, NULL, '2025-07-30 16:19:20', '2025-07-17 14:36:55'),
(2, 2, 'التجارة الإلكترونية من الألف إلى الياء', 1, 1, NULL, '2025-07-30 16:18:04', '2025-07-30 16:17:54');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `img_pay` varchar(255) DEFAULT NULL,
  `order_number` varchar(255) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `payment` varchar(255) DEFAULT NULL,
  `text_msg` text DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `phone` varchar(255) DEFAULT NULL,
  `track` int(255) DEFAULT NULL,
  `iframe` varchar(222) DEFAULT NULL,
  `invoice_file` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `cost` varchar(255) DEFAULT NULL,
  `le` varchar(255) DEFAULT NULL,
  `shoo` varchar(255) DEFAULT NULL,
  `instok` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `img_pay`, `order_number`, `user_id`, `name`, `payment`, `text_msg`, `email`, `total_amount`, `phone`, `track`, `iframe`, `invoice_file`, `address`, `cost`, `le`, `shoo`, `instok`, `created_at`, `updated_at`) VALUES
(160, NULL, NULL, '86', NULL, NULL, NULL, NULL, 0.00, NULL, 4, 'chat gpt', NULL, NULL, NULL, NULL, '0', '0', '2025-06-26 08:21:55', '2025-06-26 08:28:27'),
(161, NULL, NULL, '86', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-06-27 02:59:09', '2025-06-27 02:59:09'),
(162, NULL, NULL, '86', NULL, NULL, NULL, NULL, 0.00, NULL, 4, '&nbsp;', NULL, NULL, NULL, NULL, '0', '0', '2025-06-28 05:11:48', '2025-06-28 05:16:59'),
(164, NULL, NULL, '86', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-07-20 02:20:21', '2025-07-20 02:20:21'),
(169, NULL, NULL, '86', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-07-31 00:02:37', '2025-07-31 00:02:37'),
(170, NULL, NULL, '5', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-07-31 00:11:49', '2025-07-31 00:11:49'),
(171, NULL, NULL, '5', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-07-31 00:23:23', '2025-07-31 00:23:23'),
(172, NULL, NULL, '86', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-07-31 17:44:35', '2025-07-31 17:44:35'),
(173, NULL, NULL, '86', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-07-31 17:44:57', '2025-07-31 17:44:57'),
(174, NULL, NULL, '5', NULL, NULL, NULL, NULL, 0.00, NULL, 4, 'الطلب حاهز', NULL, NULL, NULL, NULL, '0', '0', '2025-07-31 20:24:20', '2026-02-16 04:28:25'),
(175, NULL, NULL, '86', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-07-31 22:41:11', '2025-07-31 22:41:11'),
(176, NULL, NULL, '86', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-07-31 22:41:46', '2025-07-31 22:41:46'),
(177, NULL, NULL, '86', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-08-03 05:59:41', '2025-08-03 05:59:41'),
(178, NULL, NULL, '86', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-08-21 01:08:25', '2025-08-21 01:08:25'),
(179, NULL, NULL, '86', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-08-21 01:10:32', '2025-08-21 01:10:32'),
(180, NULL, NULL, '132', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-08-27 02:45:41', '2025-08-27 02:45:41'),
(181, NULL, NULL, '86', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-10-08 02:19:12', '2025-10-08 02:19:12'),
(182, NULL, NULL, '133', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-10-08 10:20:56', '2025-10-08 10:20:56'),
(183, NULL, NULL, '86', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '0', '2025-10-08 21:21:17', '2025-10-08 21:21:17'),
(247, NULL, 'WOLF-479-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-17 03:39:56', '2026-02-17 03:39:56'),
(248, NULL, 'WOLF-480-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-17 16:55:45', '2026-02-17 16:55:45'),
(249, '1771347384.png', 'WOLF-481-A', '152', 'Test', 'زين كاش', NULL, 'Test@developer.com', 0.00, '0123456789', 4, 'sdf', NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-17 16:56:17', '2026-02-17 16:58:41'),
(250, NULL, 'WOLF-482-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-17 17:16:38', '2026-02-17 17:16:38'),
(251, '1771348658.png', 'WOLF-483-A', '152', 'refactor test', 'USDT - BEP20', NULL, 'Mahmoud@developer.com', 1510.00, '011100000000', 4, 'الطلب حاهز', NULL, NULL, '1510', '1510', NULL, NULL, '2026-02-17 17:17:26', '2026-02-17 17:18:52'),
(252, NULL, 'WOLF-484-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-17 17:36:45', '2026-02-17 17:36:45'),
(253, '1771349863.png', 'WOLF-485-A', '152', 'tesst', 'Payeer', 'MMM', 'm@m.com', 1010.00, '01010101010', 4, 'الطلب حاهز', NULL, NULL, '1010', '1010', NULL, NULL, '2026-02-17 17:37:33', '2026-02-17 17:38:24'),
(254, NULL, 'WOLF-486-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-18 01:20:54', '2026-02-18 01:20:54'),
(255, '1771377684.png', 'WOLF-487-A', '152', 'mohamed', 'زين كاش', NULL, 'Mahmoud@admindeveloper.com', 210.00, '01113278937', NULL, NULL, NULL, NULL, '210', '210', NULL, NULL, '2026-02-18 01:21:13', '2026-02-18 01:21:24'),
(256, NULL, 'WOLF-488-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-20 17:24:32', '2026-02-20 17:24:32'),
(257, NULL, 'WOLF-489-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-20 17:38:06', '2026-02-20 17:38:06'),
(258, '1771609131.png', 'WOLF-490-A', '152', 'Mahmoud Mohamed', 'زين كاش', NULL, 'mahmudsaed997@gmail.com', 3570.00, '011111111111', NULL, NULL, NULL, NULL, '3570', '3570', NULL, NULL, '2026-02-20 17:38:18', '2026-02-20 17:38:51'),
(259, NULL, 'WOLF-491-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-20 18:06:13', '2026-02-20 18:06:13'),
(260, NULL, 'WOLF-492-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-20 18:06:49', '2026-02-20 18:06:49'),
(261, NULL, 'WOLF-493-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-20 18:07:03', '2026-02-20 18:07:03'),
(262, NULL, 'WOLF-494-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-20 18:09:47', '2026-02-20 18:09:47'),
(263, NULL, 'WOLF-495-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-20 18:09:51', '2026-02-20 18:09:51'),
(264, NULL, 'WOLF-496-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-20 18:12:20', '2026-02-20 18:12:20'),
(265, NULL, 'WOLF-497-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-20 18:12:32', '2026-02-20 18:12:32'),
(266, NULL, 'WOLF-498-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-20 19:28:39', '2026-02-20 19:28:39'),
(267, NULL, 'WOLF-499-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-20 19:49:13', '2026-02-20 19:49:13'),
(268, NULL, 'WOLF-500-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-20 20:01:01', '2026-02-20 20:01:01'),
(269, NULL, 'WOLF-501-A', '152', 'Mahmoud Mohamed', 'Payeer', NULL, 'mahmudsaed997@gmail.com', 2780.00, '011111111111', NULL, NULL, NULL, NULL, '2780', '2780', NULL, NULL, '2026-02-20 20:09:31', '2026-02-20 20:09:31'),
(270, NULL, 'WOLF-502-A', '152', NULL, NULL, NULL, NULL, 0.00, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '0', '2026-02-20 20:24:37', '2026-02-20 20:24:37'),
(271, NULL, 'WOLF-503-A', '152', 'Mahmoud Mohamed', 'USDT - BEP20', NULL, 'mahmudsaed997@gmail.com', 1250.00, '01113278937', NULL, NULL, NULL, NULL, '1250', '1250', NULL, NULL, '2026-02-20 20:25:08', '2026-02-20 20:25:08'),
(272, NULL, 'WOLF-504-A', '152', NULL, NULL, '[تم استخدام كوبون مبدئي: k20 بقيمة خصم: 45]', NULL, 2505.00, NULL, 1, NULL, NULL, NULL, '2505', '2505', '0', '0', '2026-02-20 22:52:58', '2026-02-20 22:52:58'),
(273, '1771628087.png', 'WOLF-505-A', '152', 'Mahmoud mostafa', 'USDT - TRC20', '\n[تم استخدام كوبون: k20 بقيمة خصم: 45]', 'clachnight@gmail.com', 2505.00, '01113278937', 4, NULL, NULL, NULL, '2505', '2505', NULL, NULL, '2026-02-20 22:54:21', '2026-02-20 23:38:59'),
(274, NULL, 'WOLF-506-A', '152', NULL, NULL, '[تم استخدام كوبون مبدئي: k20 بقيمة خصم: 45]', NULL, 2715.00, NULL, 1, NULL, NULL, NULL, '2715', '2715', '0', '0', '2026-02-20 23:47:31', '2026-02-20 23:47:31'),
(275, NULL, 'WOLF-507-A', '152', NULL, NULL, NULL, NULL, 1165.00, NULL, 1, NULL, NULL, NULL, '1165', '1165', '0', '0', '2026-02-21 00:34:32', '2026-02-21 00:34:32'),
(276, NULL, 'WOLF-508-A', '152', NULL, NULL, '[تم استخدام كوبون مبدئي: k20 بقيمة خصم: 45]', NULL, 2725.00, NULL, 1, NULL, NULL, NULL, '2725', '2725', '0', '0', '2026-02-21 00:37:23', '2026-02-21 00:37:23'),
(277, NULL, 'WOLF-509-A', '152', NULL, NULL, '[تم استخدام كوبون مبدئي: k20 بقيمة خصم: 45]', NULL, 2725.00, NULL, 1, NULL, NULL, NULL, '2725', '2725', '0', '0', '2026-02-21 00:37:25', '2026-02-21 00:37:25'),
(278, NULL, 'WOLF-510-A', '152', NULL, NULL, '[تم استخدام كوبون مبدئي: k20 بقيمة خصم: 45]', NULL, 2725.00, NULL, 1, NULL, NULL, NULL, '2725', '2725', '0', '0', '2026-02-21 00:37:30', '2026-02-21 00:37:30'),
(279, NULL, 'WOLF-511-A', '152', NULL, NULL, '[تم استخدام كوبون مبدئي: k20 بقيمة خصم: 45]', NULL, 2725.00, NULL, 1, NULL, NULL, NULL, '2725', '2725', '0', '0', '2026-02-21 00:37:31', '2026-02-21 00:37:31'),
(280, NULL, 'WOLF-512-A', '152', NULL, NULL, '[تم استخدام كوبون مبدئي: k20 بقيمة خصم: 45]', NULL, 2725.00, NULL, 1, NULL, NULL, NULL, '2725', '2725', '0', '0', '2026-02-21 00:37:32', '2026-02-21 00:37:32'),
(281, NULL, 'WOLF-513-A', '152', NULL, NULL, NULL, NULL, 2725.00, NULL, 1, NULL, NULL, NULL, '2725', '2725', '0', '0', '2026-02-21 00:37:57', '2026-02-21 00:37:57'),
(282, NULL, 'WOLF-514-A', '152', NULL, NULL, '[تم استخدام كوبون مبدئي: k20 بقيمة خصم: 45]', NULL, 2785.00, NULL, 1, NULL, NULL, NULL, '2785', '2785', '0', '0', '2026-02-21 00:38:17', '2026-02-21 00:38:17'),
(283, '1771634434.png', 'WOLF-515-A', '152', 'TFECxuqZUteDjXD7gmcyGkn9LyGRSYJUGr', 'USDT - TRC20', '\n[تم استخدام كوبون: k20 بقيمة خصم: 45]', 'clachnight@gmail.com', 2785.00, '01113278937', 4, NULL, NULL, NULL, '2785', '2785', NULL, NULL, '2026-02-21 00:39:24', '2026-02-21 00:41:26'),
(284, NULL, 'WOLF-516-A', '152', NULL, NULL, '[تم استخدام كوبون مبدئي: k20 بقيمة خصم: 45]', NULL, 2485.00, NULL, 1, NULL, NULL, NULL, '2485', '2485', '0', '0', '2026-02-21 13:34:00', '2026-02-21 13:34:00'),
(285, NULL, 'WOLF-517-A', '152', NULL, NULL, NULL, NULL, 2700.00, NULL, 1, NULL, NULL, NULL, '2700', '2700', '0', '0', '2026-02-24 02:55:11', '2026-02-24 02:55:11'),
(286, NULL, 'WOLF-518-A', '152', NULL, NULL, NULL, NULL, 5500.00, NULL, 1, NULL, NULL, NULL, '5499.99994', '5499.99994', '0', '0', '2026-02-24 04:04:16', '2026-02-24 04:04:16'),
(287, 'receipt_order_287_1771899024.png', 'WOLF-519-A', '152', 'Mahmoud Mohamed', 'Binance', '\n[تم استخدام كوبون: k20 بقيمة خصم: 3300]', 'mahmudsaed997@gmail.com', 2200.00, '011111111111', 1, NULL, NULL, NULL, '2200', '2200', '0', '0', '2026-02-24 04:07:08', '2026-02-24 04:10:24'),
(288, 'receipt_order_288_1771961349.jpeg', 'WOLF-520-A', '154', 'wolf station', 'زين كاش', NULL, 'hjnbvcggh@gjgjnn.com', 1520.00, '0788658898', 1, NULL, NULL, NULL, '1520', '1520', '0', '0', '2026-02-24 21:27:41', '2026-02-24 21:29:09');

-- --------------------------------------------------------

--
-- Table structure for table `order_cons`
--

DROP TABLE IF EXISTS `order_cons`;
CREATE TABLE `order_cons` (
  `order_con_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `post_id` varchar(222) DEFAULT NULL,
  `post_con_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cost` varchar(255) DEFAULT NULL,
  `le` varchar(255) DEFAULT NULL,
  `delivery_file` varchar(255) DEFAULT NULL,
  `anser` varchar(255) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `title_post` varchar(255) DEFAULT NULL,
  `img_post` varchar(255) DEFAULT NULL,
  `options_json` longtext DEFAULT NULL,
  `options_hash` varchar(255) DEFAULT NULL,
  `options_extra` decimal(10,2) NOT NULL DEFAULT 0.00,
  `add` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `payment` varchar(255) DEFAULT NULL,
  `img_pay` varchar(255) DEFAULT NULL,
  `text_msg` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_cons`
--

INSERT INTO `order_cons` (`order_con_id`, `order_id`, `post_id`, `post_con_id`, `cost`, `le`, `delivery_file`, `anser`, `user_id`, `title_post`, `img_post`, `options_json`, `options_hash`, `options_extra`, `add`, `name`, `phone`, `email`, `payment`, `img_pay`, `text_msg`, `created_at`, `updated_at`) VALUES
(68, 152, '264', 148, NULL, '0', NULL, ' / ', '5', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'new', '01126218414', 'new@gamil.com', 'أورنج موني', '1741195849-اشتراك يوتيوب.webp', 'cvc', '2025-06-18 12:40:04', '2025-06-18 12:40:04'),
(69, 153, '264', 148, '000', '0', NULL, ' /  / ', '5', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'new', '01126218414', 'new@gamil.com', 'Binance', 'C:\\xampp\\tmp\\php6194.tmp', 'تتت', '2025-06-19 10:32:34', '2025-06-19 10:32:34'),
(70, 153, '264', 145, '000', '0', NULL, ' /  /  /  /  /  / 123456789', '5', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'new', '01126218414', 'new@gamil.com', 'Binance', 'C:\\xampp\\tmp\\php6194.tmp', 'تتت', '2025-06-19 10:32:34', '2025-06-19 10:32:34'),
(71, 154, '264', 148, NULL, NULL, NULL, ' / ', '5', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'new', '01126218414', 'new@gamil.com', 'أورنج موني', 'C:\\xampp\\tmp\\phpF344.tmp', 'jkl', '2025-06-19 10:40:50', '2025-06-19 10:40:50'),
(72, 156, '264', 148, '20', '0', NULL, ' / ', '5', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'new', '01126218414', 'new@gamil.com', 'crypto', 'C:\\xampp\\tmp\\phpFC74.tmp', 'vc', '2025-06-19 10:53:59', '2025-06-19 10:53:59'),
(73, 157, '264', 148, '20', '8.46', NULL, ' / ', '5', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'new', '01126218414', 'new@gamil.com', 'أورنج موني', 'C:\\xampp\\tmp\\phpFE43.tmp', 'cvcvcvc', '2025-06-22 12:15:49', '2025-06-22 12:15:49'),
(74, 157, '264', 148, '20', '0', NULL, ' / ', '5', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'new', '01126218414', 'new@gamil.com', 'أورنج موني', 'C:\\xampp\\tmp\\phpFE43.tmp', 'cvcvcvc', '2025-06-22 12:15:49', '2025-06-22 12:15:49'),
(75, 158, '264', 148, '20', '0', NULL, ' / ', '5', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'ziad', '01090426217', 'new@gamil.com', 'زين كاش', 'C:\\xampp\\tmp\\php6574.tmp', 'bvbv', '2025-06-22 12:25:00', '2025-06-22 12:25:00'),
(76, 159, '264', 148, '20', '0', NULL, ' / ', '5', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'ziad nabil', '01090426217', 'ziadn3678@gmail.com', 'زين كاش', 'C:\\xampp\\tmp\\php9F81.tmp', 'vdvdv', '2025-06-22 12:28:31', '2025-06-22 12:28:31'),
(77, 160, '264', 148, NULL, '0', NULL, ' / ', '86', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'hatem2005bushnaq@gmail.com', 'زين كاش', '/tmp/phpwNPj4r', NULL, '2025-06-26 08:22:53', '2025-06-26 08:22:53'),
(78, 161, '264', 148, NULL, '0', NULL, ' / ', '86', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'asdasd@asdasd123', 'crypto', '/tmp/phpT5HISv', NULL, '2025-06-27 02:59:46', '2025-06-27 02:59:46'),
(79, 161, '264', 148, NULL, '0', NULL, ' / ', '86', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'asdasd@asdasd123', 'crypto', '/tmp/phpT5HISv', NULL, '2025-06-27 02:59:46', '2025-06-27 02:59:46'),
(80, 161, '264', 148, NULL, '0', NULL, ' / ', '86', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'asdasd@asdasd123', 'crypto', '/tmp/phpT5HISv', NULL, '2025-06-27 02:59:46', '2025-06-27 02:59:46'),
(81, 161, '264', 148, NULL, '0', NULL, ' /  / ', '86', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'asdasd@asdasd123', 'crypto', '/tmp/phpT5HISv', NULL, '2025-06-27 02:59:46', '2025-06-27 02:59:46'),
(82, 161, '264', 148, NULL, '0', NULL, ' / ', '86', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'asdasd@asdasd123', 'crypto', '/tmp/phpT5HISv', NULL, '2025-06-27 02:59:46', '2025-06-27 02:59:46'),
(83, 161, '264', 148, NULL, '0', NULL, ' / ', '86', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'asdasd@asdasd123', 'crypto', '/tmp/phpT5HISv', NULL, '2025-06-27 02:59:46', '2025-06-27 02:59:46'),
(84, 162, '264', 148, NULL, '0', NULL, ' / ', '86', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'asdasd@asdasd123', 'زين كاش', '/tmp/phpIThGfn', NULL, '2025-06-28 05:15:05', '2025-06-28 05:15:05'),
(85, 162, '264', 148, NULL, '0', NULL, ' / ', '86', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'asdasd@asdasd123', 'زين كاش', '/tmp/phpIThGfn', NULL, '2025-06-28 05:15:05', '2025-06-28 05:15:05'),
(86, 162, '264', 148, NULL, '0', NULL, ' / ', '86', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'asdasd@asdasd123', 'زين كاش', '/tmp/phpIThGfn', NULL, '2025-06-28 05:15:05', '2025-06-28 05:15:05'),
(87, 170, '200', NULL, NULL, '0', NULL, ' / ', '5', 'اشتراك iptv - سنة 📺⚽️', '1741280261-اشتراك يوتيوب (10).webp', NULL, NULL, 0.00, '1', 'ziad nabil', '01090426217', 'ziadn3678@gmail.com', 'زين كاش', '/tmp/phpdKIjeD', 'hjhjvhj', '2025-07-31 00:21:07', '2025-07-31 00:21:07'),
(88, 174, '415', NULL, NULL, '0', NULL, ' / ', '5', 'مشتركين قنوات انستغرام', '1743877847-images (3).webp', NULL, NULL, 0.00, '1', 'ziad nabil', '01090426217', 'ziadn3678@gmail.com', 'كليك', '/tmp/phpXtd3AK', 'iuuikl', '2025-07-31 20:31:32', '2025-07-31 20:31:32'),
(89, 176, '199', NULL, NULL, '0', NULL, '', '86', 'اشتراك iptv - ست أشهر 📺⚽️', '1741280199-اشتراك يوتيوب (10).webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'haksja@gmail.com', 'زين كاش', '/tmp/php5VVHOs', NULL, '2025-07-31 22:43:18', '2025-07-31 22:43:18'),
(90, 176, '416', NULL, NULL, '0', NULL, '', '86', 'منشنات انستقرام', '1743964329-images (3).webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'haksja@gmail.com', 'زين كاش', '/tmp/php5VVHOs', NULL, '2025-07-31 22:43:18', '2025-07-31 22:43:18'),
(91, 176, '416', NULL, NULL, '0', NULL, '', '86', 'منشنات انستقرام', '1743964329-images (3).webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'haksja@gmail.com', 'زين كاش', '/tmp/php5VVHOs', NULL, '2025-07-31 22:43:18', '2025-07-31 22:43:18'),
(92, 176, '416', NULL, NULL, '0', NULL, '', '86', 'منشنات انستقرام', '1743964329-images (3).webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'haksja@gmail.com', 'زين كاش', '/tmp/php5VVHOs', NULL, '2025-07-31 22:43:18', '2025-07-31 22:43:18'),
(93, 177, '209', NULL, NULL, '0', NULL, '', '86', 'اشتراك أنمي ست أشهر لجهازين⛩️🍜', '1724605834-Screenshot 2024-08-25 200741.png', NULL, NULL, 0.00, '1', 'wolf station', '07885868555', 'hatem@bushna.gmails', 'أورنج موني', '/tmp/phppuSIOK', NULL, '2025-08-03 06:01:40', '2025-08-03 06:01:40'),
(94, 177, '325', NULL, NULL, '0', NULL, '', '86', 'ريزر جولد عالمي', '1724599743-83679b0a7847bf63fggfe89d6620c182a019.png', NULL, NULL, 0.00, '1', 'wolf station', '07885868555', 'hatem@bushna.gmails', 'أورنج موني', '/tmp/phppuSIOK', NULL, '2025-08-03 06:01:40', '2025-08-03 06:01:40'),
(95, 177, '319', NULL, NULL, '0', NULL, '', '86', 'ستيم بحريني', '1724598283-2110980.png', NULL, NULL, 0.00, '1', 'wolf station', '07885868555', 'hatem@bushna.gmails', 'أورنج موني', '/tmp/phppuSIOK', NULL, '2025-08-03 06:01:40', '2025-08-03 06:01:40'),
(96, 177, '273', NULL, NULL, '0', NULL, '', '86', 'اشتراك osn 📱', '1741250866-osn +.webp', NULL, NULL, 0.00, '1', 'wolf station', '07885868555', 'hatem@bushna.gmails', 'أورنج موني', '/tmp/phppuSIOK', NULL, '2025-08-03 06:01:40', '2025-08-03 06:01:40'),
(97, 177, '273', NULL, NULL, '0', NULL, '', '86', 'اشتراك osn 📱', '1741250866-osn +.webp', NULL, NULL, 0.00, '1', 'wolf station', '07885868555', 'hatem@bushna.gmails', 'أورنج موني', '/tmp/phppuSIOK', NULL, '2025-08-03 06:01:40', '2025-08-03 06:01:40'),
(98, 177, '273', NULL, NULL, '0', NULL, '', '86', 'اشتراك osn 📱', '1741250866-osn +.webp', NULL, NULL, 0.00, '1', 'wolf station', '07885868555', 'hatem@bushna.gmails', 'أورنج موني', '/tmp/phppuSIOK', NULL, '2025-08-03 06:01:40', '2025-08-03 06:01:40'),
(99, 177, '273', NULL, NULL, '0', NULL, '', '86', 'اشتراك osn 📱', '1741250866-osn +.webp', NULL, NULL, 0.00, '1', 'wolf station', '07885868555', 'hatem@bushna.gmails', 'أورنج موني', '/tmp/phppuSIOK', NULL, '2025-08-03 06:01:40', '2025-08-03 06:01:40'),
(100, 178, '264', NULL, NULL, '0', NULL, '', '86', 'اشتراك chat gpt 4 plus -شهر 🤖', '1741195849-اشتراك يوتيوب.webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'asdasd@asdasd123', 'زين كاش', '/tmp/phpTKf1UY', NULL, '2025-08-21 01:08:45', '2025-08-21 01:08:45'),
(101, 181, '415', NULL, NULL, '0', NULL, '', '86', 'مشتركين قنوات انستغرام', '1743877847-images (3).webp', NULL, NULL, 0.00, '1', 'wolf station', '0788044858', 'asdasd@asdasd123', 'زين كاش', '/tmp/phpzeShau', NULL, '2025-10-08 02:19:43', '2025-10-08 02:19:43'),
(102, 182, '304', NULL, NULL, '0', NULL, '', '133', 'جوجل بلاي بريطاني', '1724582927-2004532', NULL, NULL, 0.00, '1', 'omar zeidan', '0796549925', 'wefnerkj@gmail.com', 'زين كاش', NULL, 'htrehgtrgtrgtrgtrg', '2025-10-08 10:22:13', '2025-10-08 10:22:13'),
(106, 205, '258', NULL, NULL, '1530', NULL, '{\"select_6\":\"الشرط الاول موافقة محمد بشندي\",\"اختر من المدرسين\":{\"name\":\"مدرس زياد\",\"price\":1500,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمحترفين\",\"price\":30,\"type\":\"paid\"}}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"select_6\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\",\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":30,\"type\":\"paid\"}}', 'f62a3e7f565a20ce01118dacf1e8003b255582a80f95141686c74efac35e0aeb', 1530.00, '2', 'mohamed', '01113278937', 'Mahmoud@admindeveloper.com', 'أورنج موني', NULL, NULL, '2026-02-16 04:08:47', '2026-02-16 04:08:47'),
(107, 205, '257', NULL, NULL, '70', NULL, '{\"اختر من متعدد\":{\"name\":\"كورس للمحترفين\",\"price\":50,\"type\":\"paid\"}}', '152', 'أسرار التجارة الإلكترونية 📖', '1729665253-Screenshot 2024-10-22 152121.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":50,\"type\":\"paid\"}}', '0b54237618032998bbac2176f69ef65de0f0a1d82051df23cf70bb3f7eea4705', 70.00, '1', 'mohamed', '01113278937', 'Mahmoud@admindeveloper.com', 'أورنج موني', NULL, NULL, '2026-02-16 04:08:47', '2026-02-16 04:08:47'),
(108, 209, '258', NULL, NULL, '220', NULL, '{\"select_9\":\"الشرط الاول موافقة محمد بشندي\",\"اختر من المدرسين\":{\"name\":\"مدرس احمد\",\"price\":200,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمتوسطين\",\"price\":20,\"type\":\"paid\"}}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"select_9\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\",\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0627\\u062d\\u0645\\u062f\",\"price\":200,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062a\\u0648\\u0633\\u0637\\u064a\\u0646\",\"price\":20,\"type\":\"paid\"}}', 'c30440d78522134efd5eed7af08251ad63f9c4695503cf37ab07a8eff858a614', 220.00, '1', 'mohamed', '01113278937', 'Mahmoud@admindeveloper.com', 'أورنج موني', NULL, NULL, '2026-02-16 04:27:18', '2026-02-16 04:27:18'),
(109, 211, '258', NULL, NULL, '2750', NULL, '{\"select_9\":\"الشرط الاول موافقة محمد بشندي\",\"اختر من المدرسين\":{\"name\":\"مدرس محمود\",\"price\":1000,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمتوسطين\",\"price\":20,\"type\":\"paid\"}}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"select_9\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\",\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0645\\u062d\\u0645\\u0648\\u062f\",\"price\":1000,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062a\\u0648\\u0633\\u0637\\u064a\\u0646\",\"price\":20,\"type\":\"paid\"}}', 'bae7627f04acff48c523204dafd70a2bfb017d971cb73cc43a7757feac822c3d', 2750.00, '1', 'Mahmoud mostafa', '01113278937', 'Mahmudsaed997@outlook.com', 'زين كاش', NULL, NULL, '2026-02-16 05:34:09', '2026-02-16 05:34:09'),
(110, NULL, '258', NULL, NULL, NULL, NULL, '{\"اختر من المدرسين\":{\"name\":\"مدرس محمود\",\"price\":1000,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمتوسطين\",\"price\":20,\"type\":\"paid\"},\"ادخل الجيميل هنا\":null,\"وافق عالشروط 100 مرة\":\"الشرط الاول موافقة محمد بشندي\"}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0645\\u062d\\u0645\\u0648\\u062f\",\"price\":1000,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062a\\u0648\\u0633\\u0637\\u064a\\u0646\",\"price\":20,\"type\":\"paid\"},\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":null,\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\"}', '36d5f72781d3e80e7e5f43d8fed5fc0f401ab9f16c34f5453b109a47cbc34c58', 1020.00, '3', 'Mahmoud Mohamed', '01113278937', 'mahmudsaed997@gmail.com', 'USDT - BEP20', NULL, NULL, '2026-02-16 18:59:41', '2026-02-16 18:59:41'),
(111, NULL, '257', NULL, NULL, NULL, NULL, '{\"اختر من متعدد\":{\"name\":\"كورس للمحترفين\",\"price\":50,\"type\":\"paid\"}}', '152', 'أسرار التجارة الإلكترونية 📖', '1729665253-Screenshot 2024-10-22 152121.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":50,\"type\":\"paid\"}}', '0b54237618032998bbac2176f69ef65de0f0a1d82051df23cf70bb3f7eea4705', 50.00, '3', 'Mahmoud Mohamed', '01113278937', 'mahmudsaed997@gmail.com', 'USDT - BEP20', NULL, NULL, '2026-02-16 18:59:41', '2026-02-16 18:59:41'),
(112, NULL, '257', NULL, NULL, NULL, NULL, '{\"اختر من متعدد\":{\"name\":\"كورس للمحترفين\",\"price\":50,\"type\":\"paid\"}}', '152', 'أسرار التجارة الإلكترونية 📖', '1729665253-Screenshot 2024-10-22 152121.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":50,\"type\":\"paid\"}}', '0b54237618032998bbac2176f69ef65de0f0a1d82051df23cf70bb3f7eea4705', 50.00, '1', 'Mahmoud Mohamed', '01113278937', 'mahmudsaed997@gmail.com', 'زين كاش', NULL, NULL, '2026-02-16 19:11:29', '2026-02-16 19:11:29'),
(113, NULL, '258', NULL, NULL, NULL, NULL, '{\"اختر من المدرسين\":{\"name\":\"مدرس محمود\",\"price\":1000,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمحترفين\",\"price\":30,\"type\":\"paid\"},\"ادخل الجيميل هنا\":null,\"وافق عالشروط 100 مرة\":\"الشرط التاني موافقة صاحب الموقع\"}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0645\\u062d\\u0645\\u0648\\u062f\",\"price\":1000,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":30,\"type\":\"paid\"},\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":null,\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u062a\\u0627\\u0646\\u064a \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0635\\u0627\\u062d\\u0628 \\u0627\\u0644\\u0645\\u0648\\u0642\\u0639\"}', '5387e393a3d6fbc408067e3ada58005dd446a6e11eaa43d7f2ef23a5ea8036ad', 1030.00, '2', 'Mass', '011111111111', 'mass@gmail.com', 'Binance', NULL, NULL, '2026-02-16 19:23:41', '2026-02-16 19:23:41'),
(114, NULL, '258', NULL, NULL, NULL, NULL, '{\"اختر من المدرسين\":{\"name\":\"مدرس احمد\",\"price\":200,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمحترفين\",\"price\":30,\"type\":\"paid\"},\"ادخل الجيميل هنا\":null,\"وافق عالشروط 100 مرة\":\"الشرط الاول موافقة محمد بشندي\"}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0627\\u062d\\u0645\\u062f\",\"price\":200,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":30,\"type\":\"paid\"},\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":null,\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\"}', '7f82ea4a3127fe4fb3165119d1c31ee35376078492d6065917a7469c4e7efaa4', 230.00, '1', 'mass', '01012345678', 'adsprintmedia@proton.me', 'Binance', NULL, NULL, '2026-02-16 19:26:45', '2026-02-16 19:26:45'),
(115, NULL, '258', NULL, NULL, NULL, NULL, '{\"select_11\":\"الشرط التالت موافقة مدير المواقع\",\"اختر من المدرسين\":{\"name\":\"مدرس محمود\",\"price\":1000,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمبتدئين\",\"price\":10,\"type\":\"paid\"}}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"select_11\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u062a\\u0627\\u0644\\u062a \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062f\\u064a\\u0631 \\u0627\\u0644\\u0645\\u0648\\u0627\\u0642\\u0639\",\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0645\\u062d\\u0645\\u0648\\u062f\",\"price\":1000,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":10,\"type\":\"paid\"}}', '93772dac8ae69364c812a490df675ed1df1d88ba6a1e42cfe4c2da2d299ed3c3', 1010.00, '1', 'Mahmoud Mohamed', '011111111111', 'mahmudsaed997@gmail.com', 'Payeer', NULL, NULL, '2026-02-16 20:30:58', '2026-02-16 20:30:58'),
(116, NULL, '258', NULL, NULL, NULL, NULL, '{\"select_11\":\"الشرط التالت موافقة مدير المواقع\",\"اختر من المدرسين\":{\"name\":\"مدرس زياد\",\"price\":1500,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمبتدئين\",\"price\":10,\"type\":\"paid\"}}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"select_11\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u062a\\u0627\\u0644\\u062a \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062f\\u064a\\u0631 \\u0627\\u0644\\u0645\\u0648\\u0627\\u0642\\u0639\",\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":10,\"type\":\"paid\"}}', '9a5bd422d8ad7342f68ee67af374d635397fc6118e565c16967e9655041d520d', 1510.00, '2', 'Mahmoud Mohamed', '011111111111', 'mahmudsaed997@gmail.com', 'Payeer', NULL, NULL, '2026-02-16 20:43:17', '2026-02-16 20:43:17'),
(117, NULL, '257', NULL, NULL, NULL, NULL, '{\"اختر من متعدد\":{\"name\":\"كورس للمحترفين\",\"price\":50,\"type\":\"paid\"}}', '152', 'أسرار التجارة الإلكترونية 📖', '1729665253-Screenshot 2024-10-22 152121.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":50,\"type\":\"paid\"}}', '0b54237618032998bbac2176f69ef65de0f0a1d82051df23cf70bb3f7eea4705', 50.00, '1', 'Mahmoud Mohamed', '011111111111', 'mahmudsaed997@gmail.com', 'Payeer', NULL, NULL, '2026-02-16 20:43:17', '2026-02-16 20:43:17'),
(118, NULL, '258', NULL, NULL, NULL, NULL, '{\"select_9\":\"الشرط الاول موافقة محمد بشندي\",\"اختر من المدرسين\":{\"name\":\"مدرس احمد\",\"price\":200,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمحترفين\",\"price\":30,\"type\":\"paid\"}}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"select_9\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\",\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0627\\u062d\\u0645\\u062f\",\"price\":200,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":30,\"type\":\"paid\"}}', 'aaa67d734b94a795a746151b26b68ac68f4654b31a2630d8bfb91f90c0a5911e', 230.00, '1', 'Mahmoud Mohamed', '011111111111', 'mahmudsaed997@gmail.com', 'Payeer', NULL, NULL, '2026-02-16 21:10:56', '2026-02-16 21:10:56'),
(119, NULL, '258', NULL, NULL, NULL, NULL, '{\"select_11\":\"الشرط التالت موافقة مدير المواقع\",\"اختر من المدرسين\":{\"name\":\"مدرس زياد\",\"price\":1500,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمبتدئين\",\"price\":10,\"type\":\"paid\"}}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"select_11\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u062a\\u0627\\u0644\\u062a \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062f\\u064a\\u0631 \\u0627\\u0644\\u0645\\u0648\\u0627\\u0642\\u0639\",\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":10,\"type\":\"paid\"}}', '9a5bd422d8ad7342f68ee67af374d635397fc6118e565c16967e9655041d520d', 1510.00, '1', 'Mahmoud Mohamed', '01113278937', 'mahmudsaed997@gmail.com', 'Payeer', NULL, NULL, '2026-02-16 21:12:10', '2026-02-16 21:12:10'),
(120, NULL, '258', NULL, NULL, NULL, NULL, '{\"اختر من المدرسين\":{\"name\":\"مدرس زياد\",\"price\":1500,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمبتدئين\",\"price\":10,\"type\":\"paid\"},\"ادخل الجيميل هنا\":null,\"وافق عالشروط 100 مرة\":\"الشرط الاول موافقة محمد بشندي\"}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":10,\"type\":\"paid\"},\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":null,\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\"}', '19777597513db5b7a47e0a5cc5b565afe773404d8515b59cada66eb8e58609a3', 1510.00, '2', 'Mahmoud mohamed', '01113278937', 'clachnight@gmail.com', 'Binance', NULL, NULL, '2026-02-16 22:38:52', '2026-02-16 22:38:52'),
(121, NULL, '258', NULL, NULL, NULL, NULL, '{\"select_9\":\"الشرط الاول موافقة محمد بشندي\",\"اختر من المدرسين\":{\"name\":\"مدرس زياد\",\"price\":1500,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمحترفين\",\"price\":30,\"type\":\"paid\"}}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"select_9\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\",\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":30,\"type\":\"paid\"}}', '87e745bbf19611476b2221ac73611b96f4883721ebe64b382090b1244321a660', 1530.00, '1', 'Mahmoud mostafa', '01113278937', 'clachnight@gmail.com', 'USDT - TRC20', NULL, NULL, '2026-02-16 23:18:47', '2026-02-16 23:18:47'),
(122, 244, '258', NULL, NULL, NULL, 'delivery_files/1771284544_logoo.png', '{\"اختر من المدرسين\":{\"name\":\"مدرس زياد\",\"price\":1500,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمبتدئين\",\"price\":10,\"type\":\"paid\"},\"ادخل الجيميل هنا\":null,\"وافق عالشروط 100 مرة\":\"الشرط الاول موافقة محمد بشندي\"}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":10,\"type\":\"paid\"},\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":null,\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\"}', '19777597513db5b7a47e0a5cc5b565afe773404d8515b59cada66eb8e58609a3', 1510.00, '1', 'mohamed', '01113278937', 'Mahmoud@developer.com', 'USDT - TRC20', NULL, 'شكرا', '2026-02-16 23:26:59', '2026-02-16 23:32:58'),
(123, 246, '258', NULL, '1530', NULL, 'delivery_files/1771285149_logoo.png', '{\"اختر من المدرسين\":{\"name\":\"مدرس زياد\",\"price\":1500,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمحترفين\",\"price\":30,\"type\":\"paid\"},\"ادخل الجيميل هنا\":null,\"وافق عالشروط 100 مرة\":\"الشرط الاول موافقة محمد بشندي\"}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":30,\"type\":\"paid\"},\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":null,\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\"}', '3bb3ff7fd096d11b432f6fd6b7a96576e4b1432d6a042e8d7dbba93a15bfa72a', 1530.00, '1', 'mohamed', '01113278937', 'Mahmoud@developer.com', 'Binance', NULL, 'شكرا', '2026-02-16 23:38:31', '2026-02-16 23:39:32'),
(124, 249, '253', NULL, '0', '0', NULL, '', '152', 'إصدار وثيقه العمل الحر (للسعوديين) 📖', '1729498434-eaBEuU1PtXWAfQr2BIk3kwUUxq6pZZt2JzZ9AfjF.webp', NULL, NULL, 0.00, '4', 'Test', '0123456789', 'Test@developer.com', 'زين كاش', NULL, NULL, '2026-02-17 16:56:17', '2026-02-17 16:56:17'),
(125, 249, '252', NULL, '0', '0', NULL, '', '152', 'إطلاق المنتج في السوق 📖', '1729666253-Screenshot 2024-10-22 152507.png', NULL, NULL, 0.00, '3', 'Test', '0123456789', 'Test@developer.com', 'زين كاش', NULL, NULL, '2026-02-17 16:56:17', '2026-02-17 16:56:17'),
(126, 249, '251', NULL, '0', '0', NULL, '', '152', 'إعداد و تنفيذ الحملات الإعلانية 📖', '1729595276-Screenshot 2024-10-22 140727.png', NULL, NULL, 0.00, '1', 'Test', '0123456789', 'Test@developer.com', 'زين كاش', NULL, NULL, '2026-02-17 16:56:17', '2026-02-17 16:56:17'),
(127, 249, '258', NULL, '1010', '1010', NULL, '{\"اختر من المدرسين\":{\"name\":\"مدرس محمود\",\"price\":1000,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمبتدئين\",\"price\":10,\"type\":\"paid\"},\"ادخل الجيميل هنا\":null,\"وافق عالشروط 100 مرة\":\"الشرط الاول موافقة محمد بشندي\"}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0645\\u062d\\u0645\\u0648\\u062f\",\"price\":1000,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":10,\"type\":\"paid\"},\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":null,\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\"}', '854faa92aff7299c518ab2a0405453fdf88d68a46d9f5e4d4584d4de9a36d869', 1010.00, '2', 'Test', '0123456789', 'Test@developer.com', 'زين كاش', NULL, NULL, '2026-02-17 16:56:17', '2026-02-17 16:56:17'),
(128, 249, '258', NULL, '1530', '1530', NULL, '{\"select_9\":\"الشرط الاول موافقة محمد بشندي\",\"اختر من المدرسين\":{\"name\":\"مدرس زياد\",\"price\":1500,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمحترفين\",\"price\":30,\"type\":\"paid\"}}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"select_9\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\",\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":30,\"type\":\"paid\"}}', '87e745bbf19611476b2221ac73611b96f4883721ebe64b382090b1244321a660', 1530.00, '1', 'Test', '0123456789', 'Test@developer.com', 'زين كاش', NULL, NULL, '2026-02-17 16:56:17', '2026-02-17 16:56:17'),
(129, 251, '258', NULL, '1510', '1510', 'delivery_files/1771348718_new project_Corona Camera001_02-13.png', 'Password', '152', 'Gmail', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":10,\"type\":\"paid\"},\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":null,\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\"}', '19777597513db5b7a47e0a5cc5b565afe773404d8515b59cada66eb8e58609a3', 1510.00, '1', 'refactor test', '011100000000', 'Mahmoud@developer.com', 'USDT - BEP20', NULL, 'Thank you', '2026-02-17 17:17:26', '2026-02-17 17:18:38'),
(130, 253, '258', NULL, '1010', '1010', 'delivery_files/1771349887_logoo.png', '{\"اختر من المدرسين\":{\"name\":\"مدرس محمود\",\"price\":1000,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمبتدئين\",\"price\":10,\"type\":\"paid\"},\"ادخل الجيميل هنا\":null,\"وافق عالشروط 100 مرة\":\"الشرط الاول موافقة محمد بشندي\"}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0645\\u062d\\u0645\\u0648\\u062f\",\"price\":1000,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":10,\"type\":\"paid\"},\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":null,\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\"}', '854faa92aff7299c518ab2a0405453fdf88d68a46d9f5e4d4584d4de9a36d869', 1010.00, '1', 'tesst', '01010101010', 'm@m.com', 'Payeer', NULL, 'MMM', '2026-02-17 17:37:33', '2026-02-17 17:38:07'),
(131, 255, '258', NULL, '210', '210', NULL, '{\"اختر من المدرسين\":{\"name\":\"مدرس احمد\",\"price\":200,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمبتدئين\",\"price\":10,\"type\":\"paid\"},\"ادخل الجيميل هنا\":null,\"وافق عالشروط 100 مرة\":\"الشرط التالت موافقة مدير المواقع\"}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0627\\u062d\\u0645\\u062f\",\"price\":200,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":10,\"type\":\"paid\"},\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":null,\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u062a\\u0627\\u0644\\u062a \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062f\\u064a\\u0631 \\u0627\\u0644\\u0645\\u0648\\u0627\\u0642\\u0639\"}', 'a5a11a6987a5c7689f9c621c819d94f32529ec4acb940d85f565fb6d68497a43', 210.00, '1', 'mohamed', '01113278937', 'Mahmoud@admindeveloper.com', 'زين كاش', NULL, NULL, '2026-02-18 01:21:13', '2026-02-18 01:21:13'),
(132, 258, '258', NULL, '1010', '1010', NULL, '{\"اختر من المدرسين\":{\"name\":\"مدرس محمود\",\"price\":1000,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمبتدئين\",\"price\":10,\"type\":\"paid\"},\"ادخل الجيميل هنا\":null,\"وافق عالشروط 100 مرة\":\"الشرط التاني موافقة صاحب الموقع\"}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0645\\u062d\\u0645\\u0648\\u062f\",\"price\":1000,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":10,\"type\":\"paid\"},\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":null,\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u062a\\u0627\\u0646\\u064a \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0635\\u0627\\u062d\\u0628 \\u0627\\u0644\\u0645\\u0648\\u0642\\u0639\"}', '3f7b6ee9e26236203c734dd3db9d1657a48df773deb6676a2215fdb119b14c95', 1010.00, '2', 'Mahmoud Mohamed', '011111111111', 'mahmudsaed997@gmail.com', 'زين كاش', NULL, NULL, '2026-02-20 17:38:18', '2026-02-20 17:38:18'),
(133, 258, '257', NULL, '20', '20', NULL, '{\"اختر من متعدد\":{\"name\":\"كورس للمبتدئين\",\"price\":20,\"type\":\"paid\"}}', '152', 'أسرار التجارة الإلكترونية 📖', '1729665253-Screenshot 2024-10-22 152121.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":20,\"type\":\"paid\"}}', '20ef8a17e4e004357f6029d91dfdc151b1ed6843288b8a700fc504e88efeac86', 20.00, '1', 'Mahmoud Mohamed', '011111111111', 'mahmudsaed997@gmail.com', 'زين كاش', NULL, NULL, '2026-02-20 17:38:18', '2026-02-20 17:38:18'),
(134, 258, '258', NULL, '1530', '1530', NULL, '{\"اختر من المدرسين\":{\"name\":\"مدرس زياد\",\"price\":1500,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمحترفين\",\"price\":30,\"type\":\"paid\"},\"ادخل الجيميل هنا\":null,\"وافق عالشروط 100 مرة\":\"الشرط التالت موافقة مدير المواقع\"}', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":30,\"type\":\"paid\"},\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":null,\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u062a\\u0627\\u0644\\u062a \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062f\\u064a\\u0631 \\u0627\\u0644\\u0645\\u0648\\u0627\\u0642\\u0639\"}', '11e319882048881cfec171aa59ab18f24793dfe50860f7cee4f6ed014d70218d', 1530.00, '1', 'Mahmoud Mohamed', '011111111111', 'mahmudsaed997@gmail.com', 'زين كاش', NULL, NULL, '2026-02-20 17:38:18', '2026-02-20 17:38:18'),
(135, 269, '258', NULL, '1540', '1540', NULL, '{\"اختر من المدرسين\":{\"name\":\"مدرس زياد\",\"price\":1500,\"type\":\"paid\"},\"اختر من متعدد\":[{\"name\":\"كورس للمبتدئين\",\"price\":10,\"type\":\"paid\"},{\"name\":\"كورس للمحترفين\",\"price\":30,\"type\":\"paid\"}],\"ادخل الجيميل هنا\":\"MAhmoud\",\"وافق عالشروط 100 مرة\":[\"الشرط ال...', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":[{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":10,\"type\":\"paid\"},{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":30,\"type\":\"paid\"}],\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":\"MAhmoud\",\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":[\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\",\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u062a\\u0627\\u0644\\u062a \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062f\\u064a\\u0631 \\u0627\\u0644\\u0645\\u0648\\u0627\\u0642\\u0639\"]}', 'd006894132da6e20d2aaf2815387a67f55fde9f537090d93a5bfd25a577bc72c', 1540.00, '1', 'Mahmoud Mohamed', '011111111111', 'mahmudsaed997@gmail.com', 'Payeer', NULL, NULL, '2026-02-20 20:09:31', '2026-02-20 20:09:31'),
(136, 269, '258', NULL, '1240', '1240', NULL, '{\"اختر من المدرسين\":[{\"name\":\"مدرس احمد\",\"price\":200,\"type\":\"paid\"},{\"name\":\"مدرس محمود\",\"price\":1000,\"type\":\"paid\"}],\"اختر من متعدد\":[{\"name\":\"كورس للمبتدئين\",\"price\":10,\"type\":\"paid\"},{\"name\":\"كورس للمحترفين\",\"price\":30,\"type\":\"paid\"}],\"ادخل الجيمي...', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":[{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0627\\u062d\\u0645\\u062f\",\"price\":200,\"type\":\"paid\"},{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0645\\u062d\\u0645\\u0648\\u062f\",\"price\":1000,\"type\":\"paid\"}],\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":[{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":10,\"type\":\"paid\"},{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":30,\"type\":\"paid\"}],\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":\"Mahmoud@Hking.com\",\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":[\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\",\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u062a\\u0627\\u0646\\u064a \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0635\\u0627\\u062d\\u0628 \\u0627\\u0644\\u0645\\u0648\\u0642\\u0639\",\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u062a\\u0627\\u0644\\u062a \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062f\\u064a\\u0631 \\u0627\\u0644\\u0645\\u0648\\u0627\\u0642\\u0639\"]}', '646d65ac86b684e1df2f382102900179944c0e0b154ebb10f7d99fce0242da54', 1240.00, '1', 'Mahmoud Mohamed', '011111111111', 'mahmudsaed997@gmail.com', 'Payeer', NULL, NULL, '2026-02-20 20:09:31', '2026-02-20 20:09:31'),
(137, 271, '258', NULL, '1250', '1250', NULL, '{\"اختر من المدرسين\":[{\"name\":\"مدرس احمد\",\"price\":200,\"type\":\"paid\"},{\"name\":\"مدرس محمود\",\"price\":1000,\"type\":\"paid\"}],\"اختر من متعدد\":[{\"name\":\"كورس للمحترفين\",\"price\":30,\"type\":\"paid\"},{\"name\":\"كورس للمتوسطين\",\"price\":20,\"type\":\"paid\"}],\"ادخل الجيمي...', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":[{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0627\\u062d\\u0645\\u062f\",\"price\":200,\"type\":\"paid\"},{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0645\\u062d\\u0645\\u0648\\u062f\",\"price\":1000,\"type\":\"paid\"}],\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":[{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":30,\"type\":\"paid\"},{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062a\\u0648\\u0633\\u0637\\u064a\\u0646\",\"price\":20,\"type\":\"paid\"}],\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":\"MM\",\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\"}', '9d3b47f7f1afea7237477a544cea0c815a9342905f972b1f283465bf90b87c46', 1250.00, '1', 'Mahmoud Mohamed', '01113278937', 'mahmudsaed997@gmail.com', 'USDT - BEP20', NULL, NULL, '2026-02-20 20:25:08', '2026-02-20 20:25:08'),
(138, 273, '258', NULL, '2550', '2550', 'delivery_files/1771628125_logoo.png', '{\"اختر من المدرسين\":[{\"name\":\"مدرس زياد\",\"price\":1500,\"type\":\"paid\"},{\"name\":\"مدرس محمود\",\"price\":1000,\"type\":\"paid\"}],\"اختر من متعدد\":[{\"name\":\"كورس للمحترفين\",\"price\":30,\"type\":\"paid\"},{\"name\":\"كورس للمتوسطين\",\"price\":20,\"type\":\"paid\"}],\"ادخل الجيم...', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":[{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0645\\u062d\\u0645\\u0648\\u062f\",\"price\":1000,\"type\":\"paid\"}],\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":[{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":30,\"type\":\"paid\"},{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062a\\u0648\\u0633\\u0637\\u064a\\u0646\",\"price\":20,\"type\":\"paid\"}],\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":\"Mahmoud@gmail.com\",\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":[\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\",\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u062a\\u0627\\u0644\\u062a \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062f\\u064a\\u0631 \\u0627\\u0644\\u0645\\u0648\\u0627\\u0642\\u0639\"]}', 'e5501ccf9cdec537535462cc6a9d307deb15e9b7170a644c8edbb292cf9514da', 2550.00, '1', 'Mahmoud mostafa', '01113278937', 'clachnight@gmail.com', 'USDT - TRC20', NULL, 'ok', '2026-02-20 22:54:21', '2026-02-20 22:55:25');
INSERT INTO `order_cons` (`order_con_id`, `order_id`, `post_id`, `post_con_id`, `cost`, `le`, `delivery_file`, `anser`, `user_id`, `title_post`, `img_post`, `options_json`, `options_hash`, `options_extra`, `add`, `name`, `phone`, `email`, `payment`, `img_pay`, `text_msg`, `created_at`, `updated_at`) VALUES
(139, 283, '258', NULL, '2760', '2760', NULL, '{\"اختر من المدرسين\":[{\"name\":\"مدرس زياد\",\"price\":1500,\"type\":\"paid\"},{\"name\":\"مدرس احمد\",\"price\":200,\"type\":\"paid\"},{\"name\":\"مدرس محمود\",\"price\":1000,\"type\":\"paid\"}],\"اختر من متعدد\":[{\"name\":\"كورس للمبتدئين\",\"price\":10,\"type\":\"paid\"},{\"name\":\"كورس لل...', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":[{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0627\\u062d\\u0645\\u062f\",\"price\":200,\"type\":\"paid\"},{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0645\\u062d\\u0645\\u0648\\u062f\",\"price\":1000,\"type\":\"paid\"}],\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":[{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":10,\"type\":\"paid\"},{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":30,\"type\":\"paid\"},{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062a\\u0648\\u0633\\u0637\\u064a\\u0646\",\"price\":20,\"type\":\"paid\"}],\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":\"MM\",\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\"}', '88d73ed247b5d6adb3b68f2486d26a36d99006d66da67abe24f4d05929ff8c59', 2760.00, '1', 'TFECxuqZUteDjXD7gmcyGkn9LyGRSYJUGr', '01113278937', 'clachnight@gmail.com', 'USDT - TRC20', NULL, NULL, '2026-02-21 00:39:24', '2026-02-21 00:39:24'),
(140, 283, '257', NULL, '70', '70', NULL, '{\"اختر من متعدد\":[{\"name\":\"كورس للمبتدئين\",\"price\":20,\"type\":\"paid\"},{\"name\":\"كورس للمحترفين\",\"price\":50,\"type\":\"paid\"}]}', '152', 'أسرار التجارة الإلكترونية 📖', '1729665253-Screenshot 2024-10-22 152121.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":[{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":20,\"type\":\"paid\"},{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":50,\"type\":\"paid\"}]}', '235cea2cf8bbc7145a0b51d610825c03e7257ad3d1b1d127bc6d15221c591f5b', 70.00, '1', 'TFECxuqZUteDjXD7gmcyGkn9LyGRSYJUGr', '01113278937', 'clachnight@gmail.com', 'USDT - TRC20', NULL, NULL, '2026-02-21 00:39:24', '2026-02-21 00:39:24'),
(141, 287, '258', NULL, '2740', '2740', NULL, '{\"اختر من المدرسين\":[{\"name\":\"مدرس زياد\",\"price\":1500,\"type\":\"paid\"},{\"name\":\"مدرس احمد\",\"price\":200,\"type\":\"paid\"},{\"name\":\"مدرس محمود\",\"price\":1000,\"type\":\"paid\"}],\"اختر من متعدد\":[{\"name\":\"كورس للمبتدئين\",\"price\":10,\"type\":\"paid\"},{\"name\":\"كورس لل...', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":[{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0627\\u062d\\u0645\\u062f\",\"price\":200,\"type\":\"paid\"},{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0645\\u062d\\u0645\\u0648\\u062f\",\"price\":1000,\"type\":\"paid\"}],\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":[{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":10,\"type\":\"paid\"},{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":30,\"type\":\"paid\"}],\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":\"MM\",\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":[\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\",\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u062a\\u0627\\u0646\\u064a \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0635\\u0627\\u062d\\u0628 \\u0627\\u0644\\u0645\\u0648\\u0642\\u0639\",\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u062a\\u0627\\u0644\\u062a \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062f\\u064a\\u0631 \\u0627\\u0644\\u0645\\u0648\\u0627\\u0642\\u0639\"]}', '0a349c8bf20de7f1bb386fc6ce2c250f75d84a26eea76c4634a37ca33e25a6fe', 2740.00, '1', 'Mahmoud Mohamed', '011111111111', 'mahmudsaed997@gmail.com', 'Binance', NULL, NULL, '2026-02-24 04:07:25', '2026-02-24 04:07:25'),
(142, 287, '258', NULL, '2760', '2760', NULL, '{\"اختر من المدرسين\":[{\"name\":\"مدرس زياد\",\"price\":1500,\"type\":\"paid\"},{\"name\":\"مدرس احمد\",\"price\":200,\"type\":\"paid\"},{\"name\":\"مدرس محمود\",\"price\":1000,\"type\":\"paid\"}],\"اختر من متعدد\":[{\"name\":\"كورس للمبتدئين\",\"price\":10,\"type\":\"paid\"},{\"name\":\"كورس لل...', '152', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":[{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0627\\u062d\\u0645\\u062f\",\"price\":200,\"type\":\"paid\"},{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0645\\u062d\\u0645\\u0648\\u062f\",\"price\":1000,\"type\":\"paid\"}],\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":[{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u0628\\u062a\\u062f\\u0626\\u064a\\u0646\",\"price\":10,\"type\":\"paid\"},{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062d\\u062a\\u0631\\u0641\\u064a\\u0646\",\"price\":30,\"type\":\"paid\"},{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062a\\u0648\\u0633\\u0637\\u064a\\u0646\",\"price\":20,\"type\":\"paid\"}],\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":\"\\u2019\\u2019\",\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":[\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\",\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u062a\\u0627\\u0646\\u064a \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0635\\u0627\\u062d\\u0628 \\u0627\\u0644\\u0645\\u0648\\u0642\\u0639\",\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u062a\\u0627\\u0644\\u062a \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062f\\u064a\\u0631 \\u0627\\u0644\\u0645\\u0648\\u0627\\u0642\\u0639\"]}', 'ef61d9a9c8fee29099eb2e315cfd5740d3e1d0b08318e3307e64f3263bc99486', 2760.00, '1', 'Mahmoud Mohamed', '011111111111', 'mahmudsaed997@gmail.com', 'Binance', NULL, NULL, '2026-02-24 04:07:25', '2026-02-24 04:07:25'),
(143, 288, '258', NULL, '1520', '1520', NULL, '{\"اختر من المدرسين\":{\"name\":\"مدرس زياد\",\"price\":1500,\"type\":\"paid\"},\"اختر من متعدد\":{\"name\":\"كورس للمتوسطين\",\"price\":20,\"type\":\"paid\"},\"ادخل الجيميل هنا\":\"‏hjh\",\"وافق عالشروط 100 مرة\":\"الشرط الاول موافقة محمد بشندي\"}', '154', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', '{\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0627\\u0644\\u0645\\u062f\\u0631\\u0633\\u064a\\u0646\":{\"name\":\"\\u0645\\u062f\\u0631\\u0633 \\u0632\\u064a\\u0627\\u062f\",\"price\":1500,\"type\":\"paid\"},\"\\u0627\\u062e\\u062a\\u0631 \\u0645\\u0646 \\u0645\\u062a\\u0639\\u062f\\u062f\":{\"name\":\"\\u0643\\u0648\\u0631\\u0633 \\u0644\\u0644\\u0645\\u062a\\u0648\\u0633\\u0637\\u064a\\u0646\",\"price\":20,\"type\":\"paid\"},\"\\u0627\\u062f\\u062e\\u0644 \\u0627\\u0644\\u062c\\u064a\\u0645\\u064a\\u0644 \\u0647\\u0646\\u0627\":\"\\u200fhjh\",\"\\u0648\\u0627\\u0641\\u0642 \\u0639\\u0627\\u0644\\u0634\\u0631\\u0648\\u0637 100 \\u0645\\u0631\\u0629\":\"\\u0627\\u0644\\u0634\\u0631\\u0637 \\u0627\\u0644\\u0627\\u0648\\u0644 \\u0645\\u0648\\u0627\\u0641\\u0642\\u0629 \\u0645\\u062d\\u0645\\u062f \\u0628\\u0634\\u0646\\u062f\\u064a\"}', '67db5b99d69589bbcfb448efc1f2a3e0a86d1ab6b722005bff2968df689e2df6', 1520.00, '1', 'wolf station', '0788658898', 'hjnbvcggh@gjgjnn.com', 'زين كاش', NULL, NULL, '2026-02-24 21:28:12', '2026-02-24 21:28:12');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

DROP TABLE IF EXISTS `plans`;
CREATE TABLE `plans` (
  `plan_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `describe` text DEFAULT NULL,
  `Quantity` varchar(255) DEFAULT NULL,
  `discount` varchar(255) DEFAULT NULL,
  `add` varchar(255) DEFAULT NULL,
  `end` varchar(255) DEFAULT NULL,
  `code` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `shoo` varchar(255) DEFAULT NULL,
  `instok` varchar(255) DEFAULT NULL,
  `updated` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`plan_id`, `title`, `describe`, `Quantity`, `discount`, `add`, `end`, `code`, `img`, `shoo`, `instok`, `updated`, `created_at`, `updated_at`) VALUES
(13, 'Ut quo vel sunt ulla', 'Quas minus rerum ips', '10', '100', '1993-04-15', '1998-01-07', '64', NULL, '1', '1', '1769978680', '2026-02-01 18:22:44', '2026-02-01 18:44:40');

-- --------------------------------------------------------

--
-- Table structure for table `points`
--

DROP TABLE IF EXISTS `points`;
CREATE TABLE `points` (
  `point_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `point` int(20) NOT NULL,
  `rased` int(20) NOT NULL,
  `shoo` varchar(255) DEFAULT NULL,
  `instok` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `points`
--

INSERT INTO `points` (`point_id`, `name`, `point`, `rased`, `shoo`, `instok`, `created_at`, `updated_at`) VALUES
(1, 'paula', 100000, 400555, '1', '1', '2024-03-19 12:33:44', '2024-03-19 23:37:30'),
(2, 'new', 200, 1111, '1', '1', '2024-04-29 08:52:54', '2024-04-29 08:53:05');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
CREATE TABLE `posts` (
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `bab_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `describe` text DEFAULT NULL,
  `kyword` longtext DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `text` longtext DEFAULT NULL,
  `cost` varchar(255) DEFAULT NULL,
  `sales_count` int(11) NOT NULL DEFAULT 0,
  `le` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `ask` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `imgdes` varchar(500) DEFAULT NULL,
  `iframe` varchar(500) DEFAULT NULL,
  `iframe2` varchar(500) DEFAULT NULL,
  `nashr` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_best_seller` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`post_id`, `bab_id`, `title`, `describe`, `kyword`, `name`, `text`, `cost`, `sales_count`, `le`, `url`, `ask`, `img`, `imgdes`, `iframe`, `iframe2`, `nashr`, `is_active`, `is_best_seller`, `created_at`, `updated_at`) VALUES
(236, 51, 'خطة بناء محتوى - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'خطة بناء محتوى 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 خطة بناء محتوى</title>\r\n  <meta name=\"description\" content=\"جدول عملي أسبوعي يساعدك كمصمم في صناعة محتوى جذاب ومتوازن يحقق التفاعل والنمو على وسائل التواصل.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 20px;\r\n      border-radius: 10px;\r\n      transition: background-color 0.3s, transform 0.3s;\r\n      margin-top: 20px;\r\n      text-align: center;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: خطة بناء محتوى</h2>\r\n    <ul>\r\n      <li>🗓️ يحتوي على خطة نشر أسبوعية مخصصة للمصممين تضمن تنوع المحتوى وتكرار الظهور.</li>\r\n      <li>📷 يشرح نوعية المنشورات المطلوبة لكل يوم (صورة، فيديو، أداة، ثريد، تفاعل... إلخ).</li>\r\n      <li>🎯 يركّز على بناء علاقة حقيقية مع الجمهور من خلال التفاعل الذكي والمحتوى القريب منهم.</li>\r\n      <li>💡 يقدم اقتراحات لأفكار جاهزة مثل \"مصدر مجاني\" أو \"عرض تصميم سابق\" أو \"نصيحة قصيرة\".</li>\r\n      <li>📢 يساعد على كسر الجمود الإبداعي ويحفز المصمم على النشر المستمر بلا انقطاع.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني لتحتفظ به وتعود إليه متى شئت.</p>\r\n    <p>⚠️ تأكد من عدم إغلاق صفحة الدفع قبل التحويل التلقائي إلى صفحة التحميل.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – الاستمرارية تصنع الفرق… والمحتوى الجيد يفتح الأبواب.</p>\r\n  </div>\r\n\r\n  <!-- زر واتساب للتواصل -->\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 0, NULL, '.', NULL, '1729664794-Screenshot 2024-10-22 152926.png', NULL, NULL, NULL, NULL, 1, 0, '2024-07-24 04:14:15', '2025-11-14 06:03:08'),
(237, 51, 'حقق دخل شهري من المنتج الرقمي - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'حقق دخل شهري من المنتج الرقمي 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 حقق دخل شهري من المنتج الرقمي</title>\r\n  <meta name=\"description\" content=\"تعلم كيف تنشئ كتاب رقمي واحد وتبيعه آلاف المرات بدخل سلبي، بدون خبرة أو رأس مال.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 25px;\r\n      border-radius: 10px;\r\n      font-size: 16px;\r\n      text-align: center;\r\n      transition: all 0.3s ease;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n    .center {\r\n      text-align: center;\r\n      margin-top: 30px;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n\r\n      .whatsapp-button {\r\n        width: 100%;\r\n        font-size: 18px;\r\n        padding: 12px 0;\r\n      }\r\n    }\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: حقق دخل شهري من المنتج الرقمي</h2>\r\n    <ul>\r\n      <li>💡 يعلمك كيف تبني مصدر دخل من الكتب الإلكترونية بدون رأس مال ولا خبرة سابقة.</li>\r\n      <li>🧾 يشرح خطوة بخطوة كيفية كتابة الكتاب وتصميمه باستخدام Canva فقط.</li>\r\n      <li>🛒 يوضح كيفية إنشاء متجر رقمي على \"سلة\" وعرض الكتاب بطريقة تلقائية بعد الشراء.</li>\r\n      <li>📢 يعلّمك التسويق المجاني عبر TikTok والريلز ومنصات التواصل بأسلوب تسويقي جذاب.</li>\r\n      <li>🎁 يقدم لك باقة كتب جاهزة للبيع بدون حقوق، قابلة لإعادة الاستخدام مباشرة.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد إتمام الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني لتتمكن من الاحتفاظ به وتحميله لاحقًا بسهولة.</p>\r\n    <p>⚠️ تأكد من عدم إغلاق صفحة الدفع قبل أن يتم التحويل التلقائي إلى صفحة التحميل.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – كتاب واحد تنشره صح… يفتح لك باب رزق شهري ثابت.</p>\r\n  </div>\r\n\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 تواصل معنا على واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 0, NULL, '.', NULL, '1729666896-Screenshot 2024-10-23 100057.png', NULL, NULL, NULL, NULL, 0, 0, '2024-07-24 04:14:17', '2025-12-21 01:35:43'),
(238, 51, 'تعليم على موقع زيادة المتابعين في السوشال ميديا - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'تعليم على موقع زيادة المتابعين في السوشال ميديا 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 تعليم على موقع زيادة المتابعين</title>\r\n  <meta name=\"description\" content=\"شرح تفصيلي خطوة بخطوة لطريقة التسجيل، الشراء، واستخدام خدمات زيادة المتابعين على مواقع التواصل الاجتماعي.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      padding-left: 0;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 20px;\r\n      border-radius: 10px;\r\n      transition: background-color 0.3s, transform 0.3s;\r\n      margin-top: 20px;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: تعليم على موقع زيادة المتابعين</h2>\r\n    <ul>\r\n      <li>🔑 يعلمك كيف تسجل في مواقع رشق المتابعين مثل smmcpan وd3mfollow بسهولة.</li>\r\n      <li>💳 يشرح طريقة توثيق الحساب وإضافة رصيد وخطوات تفعيل الفيزا والماستر كارد.</li>\r\n      <li>📲 يرشدك لاختيار الخدمة المناسبة مثل متابعين، مشاهدات، لايكات، ويشرح الفرق بين السيرفرات.</li>\r\n      <li>📋 يوضح كيفية متابعة سجل الطلبات ومعرفة حالة التنفيذ وعدد المتبقي.</li>\r\n      <li>💡 يعطيك نصائح تسعير واقعية وفرص ربح مجربة من السوق المحلي.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني المُستخدم أثناء عملية الطلب، لتحتفظ به للرجوع لاحقًا.</p>\r\n    <p>⚠️ تأكد من عدم إغلاق صفحة الدفع قبل ظهور زر التحميل.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – أسرار الرزق الرقمي… تبدأ من فهم المنصة صح.</p>\r\n  </div>\r\n\r\n  <!-- زر واتساب للتواصل -->\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 0, NULL, '.', NULL, '1729595500-Screenshot 2024-10-22 141111.png', NULL, NULL, NULL, NULL, 1, 0, '2024-07-24 04:14:19', '2025-11-03 07:23:48'),
(240, 51, 'تحسين محرك البحث - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'تحسين محرك البحث 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 تحسين محرك البحث (SEO)</title>\r\n  <meta name=\"description\" content=\"دليل عملي لفهم أساسيات السيو وتحسين ظهور موقعك على محركات البحث بشكل احترافي وبسيط.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    button, .whatsapp-button {\r\n      background-color: gold;\r\n      color: black;\r\n      border: none;\r\n      border-radius: 8px;\r\n      padding: 10px 25px;\r\n      font-size: 16px;\r\n      cursor: pointer;\r\n      transition: all 0.3s ease;\r\n    }\r\n\r\n    button:hover {\r\n      background-color: #ffd700;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 25px;\r\n      border-radius: 10px;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n    .center {\r\n      text-align: center;\r\n      margin-top: 30px;\r\n    }\r\n\r\n    iframe {\r\n      width: 100%;\r\n      height: 315px;\r\n      border-radius: 16px;\r\n      border: none;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n\r\n      button, .whatsapp-button {\r\n        width: 100%;\r\n        font-size: 18px;\r\n        padding: 12px 0;\r\n      }\r\n    }\r\n\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: تحسين محرك البحث (SEO)</h2>\r\n    <ul>\r\n      <li>🔍 دليل مبسط للمبتدئين يُرشدك لكيفية جعل موقعك أكثر قابلية للفهرسة والفهم من قِبل محركات البحث.</li>\r\n      <li>📄 يتناول أهم عناصر تحسين الصفحات مثل العناوين والوصف التعريفي وروابط المحتوى وصور الموقع.</li>\r\n      <li>📱 يشمل نصائح متقدمة لتحسين المواقع على أجهزة الجوال، وكيفية التعامل مع Googlebot Mobile.</li>\r\n      <li>🛠️ يشرح أدوات مشرفي المواقع من Google، وكيف يمكن استخدامها لتحسين الأداء وفهم سلوك الزوّار.</li>\r\n      <li>📈 يحتوي على تقنيات تحليلية وترويجية تساعدك على رفع ترتيب موقعك وزيادة عدد الزوّار بشكل فعّال.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد إتمام الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني لتتمكن من الاحتفاظ به وتحميله لاحقًا بسهولة.</p>\r\n    <p>⚠️ تأكد من عدم إغلاق صفحة الدفع قبل أن يتم التحويل التلقائي إلى صفحة التحميل.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – مش المهم تزور الموقع… المهم تلاقيه أولًا.</p>\r\n  </div>\r\n\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 0, NULL, '.', NULL, '1729499297-dGFZj0NYXzVBcyYXLY2Y7gtdaprTWi5GNvcwS0E2.png', NULL, NULL, NULL, NULL, 1, 1, '2024-07-24 04:14:24', '2026-02-20 17:00:43'),
(241, 51, 'أنواع العملاء  - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'أنواع العملاء 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\">\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n  <title>📘 أنواع العملاء</title>\r\n  <meta name=\"description\" content=\"دليل عملي لفهم أصناف العملاء وكيفية التعامل معهم لتحقيق أفضل تجربة بيعية وتسويقية ممكنة.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      background-color: #111;\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n      line-height: 1.7;\r\n      color: #f2f2f2;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 25px;\r\n      border-radius: 10px;\r\n      font-size: 16px;\r\n      text-align: center;\r\n      transition: all 0.3s ease;\r\n      display: block;\r\n      max-width: 300px;\r\n      margin: 30px auto 0;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n\r\n      .whatsapp-button {\r\n        width: 100%;\r\n        font-size: 18px;\r\n        padding: 12px 0;\r\n      }\r\n    }\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: أنواع العملاء</h2>\r\n    <ul>\r\n      <li>🧠 يقدم تصنيفًا دقيقًا لأنواع العملاء حسب شخصياتهم وسلوكهم الشرائي.</li>\r\n      <li>🗣️ يشرح كيفية التعامل مع كل نوع من العملاء بأسلوب احترافي يزيد من فرص البيع.</li>\r\n      <li>⚠️ يسلط الضوء على العملاء الصعبين مثل المتردد، الشاكي، أو المحتال، ويعطي حلول عملية لهم.</li>\r\n      <li>👥 يميز بين العميل العاطفي والعقلي وكيف توجّه رسالتك التسويقية لكل واحد منهم.</li>\r\n      <li>📈 يساعدك على بناء أسلوب تواصلي مرن ومبني على فهم نفسي وسلوكي حقيقي.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد إتمام الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني لتتمكن من الاحتفاظ به وتحميله لاحقًا بسهولة.</p>\r\n    <p>⚠️ تأكد من عدم إغلاق صفحة الدفع قبل أن يتم التحويل التلقائي إلى صفحة التحميل.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – فهم العميل مش مهارة… هو سلاح البائع الذكي.</p>\r\n  </div>\r\n\r\n  <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n    💬 تواصل معنا عبر واتساب\r\n  </a>\r\n\r\n</body>\r\n</html>', NULL, 0, NULL, '.', NULL, '1729665837-Screenshot 2024-10-22 152827.png', NULL, NULL, NULL, NULL, 1, 1, '2024-07-24 04:14:26', '2026-02-20 17:00:52'),
(242, 51, 'الدروب شوبينق - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'الدروب شوبينق 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 الدروب شوبينق</title>\r\n  <meta name=\"description\" content=\"دليلك العملي لفهم نموذج دروب شوبينق، مميزاته، تحدياته، وكيف تبدأ تجارتك بأقل تكلفة وبأقصى مرونة.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      padding-left: 0;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 20px;\r\n      border-radius: 10px;\r\n      transition: background-color 0.3s, transform 0.3s;\r\n      margin-top: 20px;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: الدروب شوبينق</h2>\r\n    <ul>\r\n      <li>📦 يشرح نموذج دروب شوبينق وكيف يعمل بدون تخزين أو رأس مال كبير.</li>\r\n      <li>🛠️ يوضح خطوات البدء من اختيار المورد حتى إنشاء المتجر والتسويق.</li>\r\n      <li>📈 يبين كيف تتوسع بسهولة وتعرض منتجات كثيرة بدون مخاطرة.</li>\r\n      <li>⚠️ يناقش التحديات الشائعة مثل الشحن والموردين والمخزون، مع حلول عملية لكل مشكلة.</li>\r\n      <li>🌐 يعرض قائمة بأفضل مواقع الدروب شيبنج العالمية والعربية.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد إتمام عملية الدفع، سيتم تحويلك إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني مباشرة لتتمكن من الوصول إليه لاحقًا.</p>\r\n    <p>⚠️ لا تغلق صفحة الدفع قبل أن يتم تحويلك تلقائيًا إلى صفحة التحميل.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – ما تحتاجه لتبدأ تجارتك… مش رأس مال، بل فهم واضح.</p>\r\n  </div>\r\n\r\n  <!-- زر واتساب للتواصل -->\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 0, NULL, '.', NULL, '1729499188-TkgLFkM6CXlIrE3U25rZZGtA8HGM3gvRYuZYRjr1.png', NULL, NULL, NULL, NULL, 1, 1, '2024-07-24 04:14:28', '2026-02-20 17:00:41'),
(243, 51, 'الخداع التسويقي - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'الخداع التسويقي 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\">\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 الخداع التسويقي</title>\r\n  <meta name=\"description\" content=\"رحلة مثيرة تكتشف فيها كيف يمكن للتسويق أن يعيد تشكيل القيم والانطباعات دون أن يغير شيئًا من الحقيقة.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n      animation: fadeIn 0.7s ease-in-out both;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    .faq-question {\r\n      color: #FFD700;\r\n      font-weight: bold;\r\n    }\r\n\r\n    button, .whatsapp-button {\r\n      background-color: gold;\r\n      color: black;\r\n      border: none;\r\n      border-radius: 8px;\r\n      padding: 10px 25px;\r\n      font-size: 16px;\r\n      cursor: pointer;\r\n      transition: all 0.3s ease;\r\n    }\r\n\r\n    button:hover {\r\n      background-color: #ffd700;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 25px;\r\n      border-radius: 10px;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n    .center {\r\n      text-align: center;\r\n      margin-top: 30px;\r\n    }\r\n\r\n    iframe {\r\n      width: 100%;\r\n      height: 315px;\r\n      border-radius: 16px;\r\n      border: none;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n\r\n      button, .whatsapp-button {\r\n        width: 100%;\r\n        font-size: 18px;\r\n        padding: 12px 0;\r\n      }\r\n    }\r\n\r\n    @keyframes fadeIn {\r\n      from {\r\n        opacity: 0;\r\n        transform: translateY(20px);\r\n      }\r\n      to {\r\n        opacity: 1;\r\n        transform: translateY(0);\r\n      }\r\n    }\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: الخداع التسويقي</h2>\r\n    <ul>\r\n      <li>🎭 يستعرض كيف يمكن لتغليف بسيط، أو اسم جديد، أن يغيّر القيمة المدركة للمنتج بالكامل.</li>\r\n      <li>🧠 يكشف لك كيف يتأثر سلوك العميل بالتسعير، والمكان، واللغة البصرية دون أن يشعر.</li>\r\n      <li>🔎 يسلّط الضوء على تجارب حقيقية استخدمت فيها استراتيجيات تسويق جريئة لإعادة تعريف القيمة.</li>\r\n      <li>📈 يناقش العلاقة بين الإدراك والانبهار، وبين الحقيقة الفعلية لما يقدَّم.</li>\r\n      <li>💬 يحفّزك لتفكر بعين مختلفة: متى كان قرارك الشرائي حقيقيًا؟ ومتى كان موجهًا بذكاء؟</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – القيمة مش دايمًا في الشيء… أحيانًا في طريقة تقديمه.</p>\r\n  </div>\r\n\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 0, NULL, '.', NULL, '1729664898-Screenshot 2024-10-22 152754.png', NULL, NULL, NULL, NULL, 1, 1, '2024-07-24 04:14:30', '2026-02-20 17:00:50'),
(244, 51, 'التسويق في السوشال ميديا - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'التسويق في السوشال ميديا 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 التسويق في السوشال ميديا</title>\r\n  <meta name=\"description\" content=\"اتجاهات التسويق الرقمي عبر السوشال ميديا لعام 2022، مع تحليل لأهم المنصات وتكاملها مع التجارة الإلكترونية.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 20px;\r\n      border-radius: 10px;\r\n      transition: background-color 0.3s, transform 0.3s;\r\n      margin-top: 20px;\r\n      text-align: center;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: التسويق في السوشال ميديا</h2>\r\n    <ul>\r\n      <li>📱 يستعرض أهم الاتجاهات التسويقية لعام 2022 في فيسبوك، تيك توك، إنستغرام، لينكدإن، تويتر، وسناب شات.</li>\r\n      <li>🛍️ يوضح كيف اندمجت التجارة الإلكترونية داخل المنصات، مثل البث المباشر والتسوق من المنشورات.</li>\r\n      <li>🎥 يناقش صعود الفيديوهات القصيرة كأقوى محتوى جذب، ويربطها باستراتيجيات النمو.</li>\r\n      <li>🧠 يشرح أهمية الذكاء الاصطناعي، والرموز غير القابلة للاستبدال (NFTs)، والميتافيرس في المستقبل القريب.</li>\r\n      <li>📊 يحلل التوجهات بناء على بيانات وأبحاث، ويوفر روابط ومراجع موثوقة لكل منصة.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني لتتمكن من الرجوع إليه لاحقًا.</p>\r\n    <p>⚠️ تأكد من عدم إغلاق صفحة الدفع قبل التحويل التلقائي إلى صفحة التحميل.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – المنصات تتغير… والتسويق الذكي يتأقلم قبل الجميع.</p>\r\n  </div>\r\n\r\n  <!-- زر واتساب للتواصل -->\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 1, NULL, '.', NULL, '1729595761-Socia-Media-Marketing-1.png', NULL, NULL, NULL, NULL, 1, 1, '2024-07-24 04:22:31', '2026-02-20 17:00:37'),
(245, 51, 'التسويق إلى الجيل الحالي - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'التسويق إلى الجيل الحالي 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\">\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n  <title>📘 التسويق إلى الجيل الحالي (جيل Z)</title>\r\n  <meta name=\"description\" content=\"اكتشف كيف تسوّق بذكاء لجيل Z الذي وُلد في قلب التكنولوجيا، وتعلم استراتيجيات التأثير والإقناع المناسبة لهذا الجيل المختلف.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      background-color: #111;\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 25px;\r\n      border-radius: 10px;\r\n      font-size: 16px;\r\n      text-align: center;\r\n      transition: all 0.3s ease;\r\n      display: block;\r\n      max-width: 300px;\r\n      margin: 30px auto 0;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n\r\n      .whatsapp-button {\r\n        width: 100%;\r\n        font-size: 18px;\r\n        padding: 12px 0;\r\n      }\r\n    }\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: التسويق إلى الجيل الحالي (جيل Z)</h2>\r\n    <ul>\r\n      <li>📱 يعرض خصائص وسلوكيات جيل Z الذين ولدوا بين 1997 و2015، ويحلل كيف يستهلكون المحتوى.</li>\r\n      <li>🎯 يوضح استراتيجيات التسويق المناسبة لهذا الجيل من خلال التركيز على الأصالة، والتفاعل، والدقة.</li>\r\n      <li>🎥 يناقش دور الفيديوهات القصيرة، المؤثرين، والمحتوى السريع في بناء الجاذبية للمنتج.</li>\r\n      <li>🌱 يؤكد أهمية دعم القضايا الاجتماعية والبيئية لكسب ثقة وولاء هذا الجيل.</li>\r\n      <li>📊 يستعرض بيانات وسلوكيات استخدام المنصات مثل TikTok وSnapchat ويوضح تأثيرها في قرارات الشراء.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد الدفع، سيتم تحويلك تلقائيًا إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني لتتمكن من الرجوع إليه لاحقًا متى شئت.</p>\r\n    <p>⚠️ لا تغلق صفحة الدفع قبل ظهور زر التحميل لضمان استلام الملف.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – لا تسوّق لهم كما اعتدت… افهمهم أولاً، وتألق.</p>\r\n  </div>\r\n\r\n  <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n    💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n  </a>\r\n\r\n</body>\r\n</html>', NULL, 0, NULL, '.', NULL, '1729665033-Screenshot 2024-10-22 152709.png', NULL, NULL, NULL, NULL, 1, 1, '2024-07-24 04:22:34', '2026-02-20 17:00:45');
INSERT INTO `posts` (`post_id`, `bab_id`, `title`, `describe`, `kyword`, `name`, `text`, `cost`, `sales_count`, `le`, `url`, `ask`, `img`, `imgdes`, `iframe`, `iframe2`, `nashr`, `is_active`, `is_best_seller`, `created_at`, `updated_at`) VALUES
(246, 51, 'التسويق الخفي - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'التسويق الخفي 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 التسويق الخفي</title>\r\n  <meta name=\"description\" content=\"استراتيجية تسويقية ذكية تستهدف عقول الناس دون وعيهم المباشر، وتزرع الفضول والانجذاب بذكاء.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 20px;\r\n      border-radius: 10px;\r\n      transition: background-color 0.3s, transform 0.3s;\r\n      margin-top: 20px;\r\n      text-align: center;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: التسويق الخفي</h2>\r\n    <ul>\r\n      <li>🧠 يشرح مفهوم التسويق الخفي وكيفية التأثير على عقل المستهلك دون أن يدرك أنه يتعرض لتسويق.</li>\r\n      <li>🎥 يستعرض أمثلة حقيقية من أفلام ومواقف عامة تُستخدم فيها المنتجات بشكل غير مباشر.</li>\r\n      <li>🔍 يوضح كيف تثير الفضول وتولد التفاعل باستخدام التجربة بدلاً من الإعلان المباشر.</li>\r\n      <li>📢 يشرح الفرق بين التسويق الخفي، وشبه الخفي، والتسويق المفتوح مع تطبيقات عملية.</li>\r\n      <li>⚠️ يناقش المخاطر والمزالق المحتملة عند استخدام هذا الأسلوب وكيف تتجنب الضرر لسمعتك.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني الذي أدخلته أثناء الطلب لتتمكن من الرجوع إليه لاحقًا.</p>\r\n    <p>⚠️ تنبيه: لا تغلق صفحة الدفع قبل التحويل إلى صفحة التحميل لضمان استلام الملف.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – بعض التأثير لا يحتاج أن يُرى… فقط أن يُشعر.</p>\r\n  </div>\r\n\r\n  <!-- زر واتساب للتواصل -->\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 0, NULL, '.', NULL, '1729664935-Screenshot 2024-10-22 152657.png', NULL, NULL, NULL, NULL, 1, 1, '2024-07-24 04:22:36', '2026-02-20 17:00:48'),
(247, 51, 'التسويق الالكتروني من البداية الى الإحتراف - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'التسويق الالكتروني من البداية الى الإحتراف 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 التسويق الإلكتروني من البداية إلى الاحتراف</title>\r\n  <meta name=\"description\" content=\"دليل شامل يشرح أهم استراتيجيات التسويق الإلكتروني بأسلوب تطبيقي منظم وعملي.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 25px;\r\n      border-radius: 10px;\r\n      font-size: 16px;\r\n      text-align: center;\r\n      transition: all 0.3s ease;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n    .center {\r\n      text-align: center;\r\n      margin-top: 30px;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n\r\n      .whatsapp-button {\r\n        width: 100%;\r\n        font-size: 18px;\r\n        padding: 12px 0;\r\n      }\r\n    }\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: التسويق الإلكتروني من البداية إلى الاحتراف</h2>\r\n    <ul>\r\n      <li>📧 يشرح كيف تبني قائمة بريدية فعالة وتستخدمها في الترويج المستمر.</li>\r\n      <li>🧠 يوضح الفرق بين التسويق عبر المحتوى، والإعلانات، والسوشال ميديا.</li>\r\n      <li>📈 يعطيك خطة متكاملة لتحسين التفاعل وزيادة الزوار والمبيعات.</li>\r\n      <li>📊 يحتوي على مقارنات وأدوات عملية لقياس الأداء وتحليل النتائج.</li>\r\n      <li>🎯 يربط بين كل استراتيجيات التسويق ويوضح متى تستخدم كل واحدة منها.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد إتمام الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني لتتمكن من الاحتفاظ به وتحميله لاحقًا بسهولة.</p>\r\n    <p>⚠️ تأكد من عدم إغلاق صفحة الدفع قبل أن يتم التحويل التلقائي إلى صفحة التحميل.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – اعرف كيف توصل صوتك، وخلّي التسويق يشتغل بدالك.</p>\r\n  </div>\r\n\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 0, NULL, '.', NULL, '1729664980-Screenshot 2024-10-22 152635.png', NULL, NULL, NULL, NULL, 1, 1, '2024-07-24 04:22:39', '2026-02-20 17:00:33'),
(248, 51, 'التجارة الإلكترونية - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'التجارة الإلكترونية 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 التجارة الإلكترونية</title>\r\n  <meta name=\"description\" content=\"عرض مرئي شامل يشرح لك التجارة الإلكترونية وأنواع المنصات وطريقة البيع والاختيار بينها بخطوات عملية واضحة.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 20px;\r\n      border-radius: 10px;\r\n      transition: background-color 0.3s, transform 0.3s;\r\n      margin-top: 20px;\r\n      text-align: center;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: التجارة الإلكترونية</h2>\r\n    <ul>\r\n      <li>🛍️ يشرح مفهوم التجارة الإلكترونية ومميزاتها مقارنة بالتجارة التقليدية.</li>\r\n      <li>📦 يوضح الفرق بين المنصات المفتوحة مثل أمازون ونون، والمنصات الخاصة مثل سلة وزد.</li>\r\n      <li>🚀 يحتوي على نصائح واضحة لاختيار المنتج الصحيح وتجربة البيع قبل التوسع.</li>\r\n      <li>📱 يشرح طرق الترويج المجاني والمدفوع عبر سناب شات وإنستغرام.</li>\r\n      <li>💡 يعرض أفضل الممارسات للبدء بدون رأس مال كبير وكيف تبدأ خطوة بخطوة.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني الذي أدخلته أثناء الطلب لتتمكن من الرجوع إليه لاحقًا.</p>\r\n    <p>⚠️ تنبيه: لا تغلق صفحة الدفع قبل أن يتم التحويل إلى صفحة التحميل لضمان استلام الملف.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – لا تبدأ مشروعك قبل ما تشوف الصورة الكاملة… وهي هون.</p>\r\n  </div>\r\n\r\n  <!-- زر واتساب للتواصل -->\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 0, NULL, '.', NULL, '1729666387-Screenshot 2024-10-22 152613.png', NULL, NULL, NULL, NULL, 0, 0, '2024-07-24 04:22:41', '2025-12-21 01:24:30'),
(249, 51, 'التجارة الإلكترونية من الألف إلى الياء - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'التجارة الإلكترونية من الألف إلى الياء 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 التجارة الإلكترونية من الألف إلى الياء</title>\r\n  <meta name=\"description\" content=\"مرجع عملي شامل يأخذك من المفاهيم الأساسية إلى الأدوات والمنصات الاحترافية في عالم التجارة الإلكترونية.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 25px;\r\n      border-radius: 10px;\r\n      font-size: 16px;\r\n      text-align: center;\r\n      transition: all 0.3s ease;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n    .center {\r\n      text-align: center;\r\n      margin-top: 30px;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n\r\n      .whatsapp-button {\r\n        width: 100%;\r\n        font-size: 18px;\r\n        padding: 12px 0;\r\n      }\r\n    }\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: التجارة الإلكترونية من الألف إلى الياء</h2>\r\n    <ul>\r\n      <li>💻 يشرح أساسيات التجارة الإلكترونية وأنواعها المختلفة والفرق بينها وبين التجارة التقليدية.</li>\r\n      <li>🔧 يستعرض أفضل الأدوات والمنصات الرقمية التي تُستخدم لبناء متجر إلكتروني احترافي.</li>\r\n      <li>📈 يوضح طرق تعلم التسويق الرقمي من خلال الكورسات والكتب المجانية والشهادات المعتمدة.</li>\r\n      <li>📲 يغطي التسويق عبر السوشال ميديا والبريد الإلكتروني وتطبيقات الجوال بالتفصيل.</li>\r\n      <li>🧠 يحتوي على خطوات بناء استراتيجية تسويق إلكتروني ناجحة وتحليل الأداء وتطوير المحتوى.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد إتمام الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني لتتمكن من الاحتفاظ به وتحميله لاحقًا بسهولة.</p>\r\n    <p>⚠️ تأكد من عدم إغلاق صفحة الدفع قبل أن يتم التحويل التلقائي إلى صفحة التحميل.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – النجاح في التجارة يبدأ بفهم رقمي شامل… وهذا الكتاب دليلك.</p>\r\n  </div>\r\n\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم عبر واتساب – تواصل معنا الآن\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 0, NULL, '.', NULL, '1729665199-Screenshot 2024-10-22 152558.png', NULL, NULL, NULL, NULL, 1, 0, '2024-07-24 04:22:43', '2025-11-14 23:30:17'),
(251, 51, 'إعداد و تنفيذ الحملات الإعلانية - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'إعداد و تنفيذ الحملات الإعلانية 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 إعداد وتنفيذ الحملات الإعلانية</title>\r\n  <meta name=\"description\" content=\"دليل عملي شامل لتخطيط وتنفيذ حملات إعلامية وإعلانية ناجحة باستخدام المحتوى الرقمي والمنصات الاجتماعية.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 20px;\r\n      border-radius: 10px;\r\n      transition: background-color 0.3s, transform 0.3s;\r\n      margin-top: 20px;\r\n      text-align: center;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: إعداد وتنفيذ الحملات الإعلانية</h2>\r\n    <ul>\r\n      <li>🎯 يقدم الفرق بين الحملات الإعلامية والإعلانية، ويوضح كيف تُبنى كل واحدة منهما بشكل استراتيجي.</li>\r\n      <li>🧠 يعرض مراحل تخطيط الحملة من تحديد الأهداف، إلى دراسة السوق وتحديد الجمهور وتصميم الهوية.</li>\r\n      <li>📢 يشرح صناعة المحتوى بجميع أشكاله (مكتوب، مرئي، مسموع) وأفضل الوسائل لنشره بفعالية.</li>\r\n      <li>📱 يتناول استخدام الوسوم (الهاشتاغ) واختيار المنصات المناسبة وتفاصيل تنفيذ الحملة عبر السوشال ميديا.</li>\r\n      <li>📊 يُغطي مرحلة التقييم وقياس الأثر مع أدوات تحليل فعّالة مثل Hootsuite وBuffer وطرق فهم النتائج.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني الذي أدخلته أثناء الطلب لتحتفظ به وتراجعه لاحقًا.</p>\r\n    <p>⚠️ تنبيه: لا تغلق صفحة الدفع قبل التحويل إلى صفحة التحميل لضمان استلام الملف.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – الحملة الناجحة تُخطط… لا تُرتجل.</p>\r\n  </div>\r\n\r\n  <!-- زر واتساب للتواصل -->\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>\r\n<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 إعداد وتنفيذ الحملات الإعلانية</title>\r\n  <meta name=\"description\" content=\"دليل عملي شامل لتخطيط وتنفيذ حملات إعلامية وإعلانية ناجحة باستخدام المحتوى الرقمي والمنصات الاجتماعية.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 20px;\r\n      border-radius: 10px;\r\n      transition: background-color 0.3s, transform 0.3s;\r\n      margin-top: 20px;\r\n      text-align: center;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: إعداد وتنفيذ الحملات الإعلانية</h2>\r\n    <ul>\r\n      <li>🎯 يقدم الفرق بين الحملات الإعلامية والإعلانية، ويوضح كيف تُبنى كل واحدة منهما بشكل استراتيجي.</li>\r\n      <li>🧠 يعرض مراحل تخطيط الحملة من تحديد الأهداف، إلى دراسة السوق وتحديد الجمهور وتصميم الهوية.</li>\r\n      <li>📢 يشرح صناعة المحتوى بجميع أشكاله (مكتوب، مرئي، مسموع) وأفضل الوسائل لنشره بفعالية.</li>\r\n      <li>📱 يتناول استخدام الوسوم (الهاشتاغ) واختيار المنصات المناسبة وتفاصيل تنفيذ الحملة عبر السوشال ميديا.</li>\r\n      <li>📊 يُغطي مرحلة التقييم وقياس الأثر مع أدوات تحليل فعّالة مثل Hootsuite وBuffer وطرق فهم النتائج.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني الذي أدخلته أثناء الطلب لتحتفظ به وتراجعه لاحقًا.</p>\r\n    <p>⚠️ تنبيه: لا تغلق صفحة الدفع قبل التحويل إلى صفحة التحميل لضمان استلام الملف.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – الحملة الناجحة تُخطط… لا تُرتجل.</p>\r\n  </div>\r\n\r\n  <!-- زر واتساب للتواصل -->\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 1, NULL, '.', NULL, '1729595276-Screenshot 2024-10-22 140727.png', NULL, NULL, NULL, NULL, 1, 1, '2024-07-24 04:22:49', '2026-02-20 17:00:18'),
(252, 51, 'إطلاق المنتج في السوق - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'إطلاق المنتج في السوق 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 إطلاق المنتج في السوق</title>\r\n  <meta name=\"description\" content=\"دليل عملي لبناء استراتيجية إطلاق ناجحة تضمن دخول منتجك إلى السوق بثقة وتخطيط ذكي.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n      animation: fadeIn 0.7s ease-in-out both;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    button, .whatsapp-button {\r\n      background-color: gold;\r\n      color: black;\r\n      border: none;\r\n      border-radius: 8px;\r\n      padding: 10px 25px;\r\n      font-size: 16px;\r\n      cursor: pointer;\r\n      transition: all 0.3s ease;\r\n    }\r\n\r\n    button:hover {\r\n      background-color: #ffd700;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 25px;\r\n      border-radius: 10px;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n    .center {\r\n      text-align: center;\r\n      margin-top: 30px;\r\n    }\r\n\r\n    iframe {\r\n      width: 100%;\r\n      height: 315px;\r\n      border-radius: 16px;\r\n      border: none;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n\r\n      button, .whatsapp-button {\r\n        width: 100%;\r\n        font-size: 18px;\r\n        padding: 12px 0;\r\n      }\r\n    }\r\n\r\n    @keyframes fadeIn {\r\n      from {\r\n        opacity: 0;\r\n        transform: translateY(20px);\r\n      }\r\n      to {\r\n        opacity: 1;\r\n        transform: translateY(0);\r\n      }\r\n    }\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: إطلاق المنتج في السوق</h2>\r\n    <ul>\r\n      <li>🚀 يشرح لك كيف تبني خطة إطلاق منتج (GTM) تستهدف الجمهور الصح وتوصل رسالتك بوضوح.</li>\r\n      <li>📊 يفصّل خطوات إعداد الاستراتيجية من تحليل السوق إلى اختيار القنوات والتوزيع.</li>\r\n      <li>🧠 يعلمك كيف تحدد المشكلة اللي يحلها منتجك وتقنع بها العميل المناسب.</li>\r\n      <li>🔄 يوضح رحلة المشتري ومراحل التحويل وكيف تتابع الأداء وتحسن النتائج.</li>\r\n      <li>📈 يربط بين التخطيط الذكي والتوسع السوقي، ويعرض عناصر المنافسة والتوزيع بوضوح.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد إتمام الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني لتتمكن من الاحتفاظ به وتحميله لاحقًا بسهولة.</p>\r\n    <p>⚠️ تأكد من عدم إغلاق صفحة الدفع قبل أن يتم التحويل التلقائي إلى صفحة التحميل.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – منتجك ممتاز؟ أثبت ذلك بخطة إطلاق محترفة.</p>\r\n  </div>\r\n\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 1, NULL, '.', NULL, '1729666253-Screenshot 2024-10-22 152507.png', NULL, NULL, NULL, NULL, 1, 1, '2024-07-24 04:22:51', '2026-02-20 17:00:14'),
(253, 51, 'إصدار وثيقه العمل الحر (للسعوديين) - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'إصدار وثيقه العمل الحر (للسعوديين) 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 إصدار وثيقة العمل الحر (للسعوديين)</title>\r\n  <meta name=\"description\" content=\"دليل شامل للمواطنين السعوديين يوضح طريقة إصدار وثيقة العمل الحر والشهادات المطلوبة لتحقيق دخل قانوني ومستقر.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 25px;\r\n      border-radius: 10px;\r\n      font-size: 16px;\r\n      text-align: center;\r\n      transition: all 0.3s ease;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n    .center {\r\n      text-align: center;\r\n      margin-top: 30px;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n\r\n      .whatsapp-button {\r\n        width: 100%;\r\n        font-size: 18px;\r\n        padding: 12px 0;\r\n      }\r\n    }\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: إصدار وثيقة العمل الحر (للسعوديين)</h2>\r\n    <ul>\r\n      <li>🧾 يشرح ما هي وثيقة العمل الحر ومن يحق له الحصول عليها في المملكة العربية السعودية.</li>\r\n      <li>🛠️ يوضح الشروط الأساسية والخطوات الدقيقة للتسجيل في منصة العمل الحر.</li>\r\n      <li>🎓 يرشدك لكيفية استخراج شهادات من دورات دروب حتى لو لم تكن تحمل شهادة جامعية.</li>\r\n      <li>📋 يشمل الإجابات الخاصة بدورات \"خدمة العملاء\" و\"إتقان عملية البيع\" المعتمدة من المنصة.</li>\r\n      <li>📢 يوضح لك كيف تقدم وثيقتك رسميًا وتحصل عليها بسهولة خلال أوقات العمل.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد إتمام الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني لتتمكن من الاحتفاظ به وتحميله لاحقًا بسهولة.</p>\r\n    <p>⚠️ تأكد من عدم إغلاق صفحة الدفع قبل أن يتم التحويل التلقائي إلى صفحة التحميل.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – الاستقلال يبدأ بخطوة… ووثيقتك أول باب.</p>\r\n  </div>\r\n\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم عبر واتساب – تواصل معنا الآن\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 1, NULL, '.', NULL, '1729498434-eaBEuU1PtXWAfQr2BIk3kwUUxq6pZZt2JzZ9AfjF.webp', NULL, NULL, NULL, NULL, 1, 1, '2024-07-24 04:22:54', '2026-02-20 17:00:10'),
(254, 51, 'أسرار التسويق بالمحتوى على تيك توك - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'أسرار التسويق بالمحتوى على تيك توك 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 أسرار التسويق بالمحتوى على تيك توك</title>\r\n  <meta name=\"description\" content=\"اكتشف كيف تصنع محتوى مؤثر على تيك توك يجلب زيارات ومبيعات حقيقية بدون إعلانات ممولة.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 20px;\r\n      border-radius: 10px;\r\n      transition: background-color 0.3s, transform 0.3s;\r\n      margin-top: 20px;\r\n      text-align: center;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: أسرار التسويق بالمحتوى على تيك توك</h2>\r\n    <ul>\r\n      <li>🎥 يعلمك كيف تصنع فيديوهات يومية مؤثرة تجذب المتابعين وتزيد من مبيعاتك بدون إعلان ممول.</li>\r\n      <li>📊 يعرض استراتيجيات تحليل المنافسين واستخدام نفس أساليبهم بأسلوبك الخاص.</li>\r\n      <li>🧠 يوضح أهمية دراسة التعليقات واستخدام احتياجات الجمهور كمادة تسويقية.</li>\r\n      <li>🎤 يوصيك باستخدام صوتك الطبيعي أو أصوات ترند لصنع محتوى أكثر واقعية وقرباً.</li>\r\n      <li>📦 يناسب المتاجر الرقمية ويوضح كيف تتابع العميل وتبني قاعدة عملاء بسهولة عبر واتساب.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني لتتمكن من الرجوع إليه لاحقًا متى شئت.</p>\r\n    <p>⚠️ تأكد من عدم إغلاق صفحة الدفع قبل أن يتم التحويل التلقائي إلى صفحة التحميل.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – فيديو واحد يُتقن… أفضل من ألف إعلان لا يُشاهد.</p>\r\n  </div>\r\n\r\n  <!-- زر واتساب للتواصل -->\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 0, NULL, '.', NULL, '1729666442-Screenshot 2024-10-22 152428.png', NULL, NULL, NULL, NULL, 1, 1, '2024-07-24 04:27:43', '2026-02-20 17:00:01');
INSERT INTO `posts` (`post_id`, `bab_id`, `title`, `describe`, `kyword`, `name`, `text`, `cost`, `sales_count`, `le`, `url`, `ask`, `img`, `imgdes`, `iframe`, `iframe2`, `nashr`, `is_active`, `is_best_seller`, `created_at`, `updated_at`) VALUES
(255, 51, 'أسرار التسويق بالعموله في علي إكسبرس - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'أسرار التسويق بالعموله في علي إكسبرس 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\">\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n  <title>📘 أسرار التسويق بالعمولة في علي إكسبرس</title>\r\n  <meta name=\"description\" content=\"📱 تعلم كيف تبدأ التسويق بالعمولة من خلال علي إكسبرس باستخدام الجوال فقط.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 25px;\r\n      border-radius: 10px;\r\n      font-size: 16px;\r\n      text-align: center;\r\n      transition: all 0.3s ease;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n    .center {\r\n      text-align: center;\r\n      margin-top: 30px;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n\r\n      .whatsapp-button {\r\n        width: 100%;\r\n        font-size: 18px;\r\n        padding: 12px 0;\r\n      }\r\n    }\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: أسرار التسويق بالعمولة في علي إكسبرس</h2>\r\n    <ul>\r\n      <li>📱 يعلمك كيفية الربح من علي إكسبرس باستخدام الجوال فقط، دون الحاجة لأي معدات أو منصات معقدة.</li>\r\n      <li>🔗 يشرح طريقة التسجيل خطوة بخطوة في برنامج التسويق بالعمولة من موقع AliExpress الرسمي.</li>\r\n      <li>💰 يكشف مزايا البرنامج مثل قبول المبتدئين، عمولة جيدة، ومدة كوكيز طويلة تضمن أرباحًا أعلى.</li>\r\n      <li>🛍️ يوضح كيف تختار المنتجات المناسبة وتنشر روابطك بطريقة تؤدي إلى مبيعات فعلية.</li>\r\n      <li>📧 يتضمن تعليمات لقبول الحساب وتفعيل الإشعارات لضمان استمرارك في البرنامج دون مشاكل.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع وتحميل الكتاب</h2>\r\n    <p>💰 بعد الدفع، سيتم تحويلك إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>⚠️ لا تغلق الصفحة بعد الدفع لضمان الوصول إلى رابط التحميل.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – المعرفة تبدأ من هنا، وحياتك تصبح أفضل.</p>\r\n  </div>\r\n\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 تواصل معنا عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 0, NULL, '.', NULL, '1729498950-2eekcskS6bAeiPrPSKj3oO6dSTkWLa4cWAVQDIZ6.webp', NULL, NULL, NULL, NULL, 1, 1, '2024-07-24 04:27:46', '2026-02-20 17:00:21'),
(256, 51, 'أسرار التجارة و الإشتراكات الرقمية - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'أسرار التجارة و الإشتراكات الرقمية 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\" />\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0\" />\r\n  <title>📘 أسرار التسويق بالعمولة في علي إكسبرس</title>\r\n  <meta name=\"description\" content=\"تعلم كيف تبدأ التسويق بالعمولة مع AliExpress من الجوال فقط، خطوة بخطوة، بدون رأس مال.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 20px;\r\n      border-radius: 10px;\r\n      transition: background-color 0.3s, transform 0.3s;\r\n      margin-top: 20px;\r\n      text-align: center;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: أسرار التسويق بالعمولة في علي إكسبرس</h2>\r\n    <ul>\r\n      <li>📱 يعلمك كيف تبدأ التسويق بالعمولة من جوالك فقط، بدون استخدام لابتوب أو رأس مال.</li>\r\n      <li>🛒 يشرح خطوات التسجيل في برنامج الشركاء وكيف يتم قبولك بسهولة حتى لو ما عندك جمهور.</li>\r\n      <li>🔗 يريك كيف تحصل على روابط المنتجات وتبدأ بنشرها لتحقيق عمولات مباشرة.</li>\r\n      <li>📊 يوضح كيفية معرفة نسبة العمولة لكل منتج قبل التسويق له.</li>\r\n      <li>🚀 مناسب لأي شخص يريد دخل إضافي بسيط وسريع من الإنترنت بدون تعقيد.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني لتحتفظ به وتراجعه لاحقًا.</p>\r\n    <p>⚠️ تأكد من عدم إغلاق صفحة الدفع قبل التحويل التلقائي إلى صفحة التحميل.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – عمولة وحدة تكفي تبدأ، لكن الاستمرار هو سر اللعبة.</p>\r\n  </div>\r\n\r\n  <!-- زر واتساب للتواصل -->\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 0, NULL, '.', NULL, '1729596836-Ipr66lgPpOxkx8eRxRdWYikDvSwA39icobAOMcb2.webp', NULL, NULL, NULL, NULL, 1, 1, '2024-07-24 04:27:48', '2026-02-20 16:59:56'),
(257, 51, 'أسرار التجارة الإلكترونية - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'أسرار التجارة الإلكترونية 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\">\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n  <title>📘 أسرار التجارة الإلكترونية</title>\r\n  <meta name=\"description\" content=\"دليل ذكي يفتح لك أبواب التجارة الإلكترونية باستخدام أدوات رخيصة واستراتيجيات ذكية لزيادة الأرباح.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n    }\r\n\r\n    body {\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n      background-color: #111;\r\n    }\r\n\r\n    .card h2,\r\n    .card p,\r\n    .card ul,\r\n    .card li {\r\n      direction: rtl !important;\r\n      text-align: right !important;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 25px;\r\n      border-radius: 10px;\r\n      font-size: 16px;\r\n      text-align: center;\r\n      transition: all 0.3s ease;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n    .center {\r\n      text-align: center;\r\n      margin-top: 30px;\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n\r\n      .whatsapp-button {\r\n        width: 100%;\r\n        font-size: 18px;\r\n        padding: 12px 0;\r\n      }\r\n    }\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: أسرار التجارة الإلكترونية</h2>\r\n    <ul>\r\n      <li>📈 يشرح كيف تبدأ تجارتك الإلكترونية بخطوات مدروسة من التخطيط حتى التحسين.</li>\r\n      <li>🧠 يقدم أدوات واستراتيجيات لزيادة الزيارات والمبيعات بطريقة ذكية وبأقل التكاليف.</li>\r\n      <li>🛒 يحتوي على قائمة ذهبية بـ 7 مواقع للحصول على اشتراكات وأدوات رقمية بأسعار رمزية.</li>\r\n      <li>📊 يعلمك تحليل الأداء التسويقي لمتجرك وكيف تتطور باستمرار بناء على الأرقام.</li>\r\n      <li>💡 يكشف لك حيل ونصائح عملية من خبرة حقيقية لبناء مشروع رقمي ناجح ومستقر.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد إتمام الدفع، سيتم تحويلك مباشرة إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني لتتمكن من الاحتفاظ به وتحميله لاحقًا بسهولة.</p>\r\n    <p>⚠️ تأكد من عدم إغلاق صفحة الدفع قبل أن يتم التحويل التلقائي إلى صفحة التحميل.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – التجارة الذكية مش بس أفكار… هي أدوات تُختار بعناية.</p>\r\n  </div>\r\n\r\n  <div class=\"center\">\r\n    <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n      💬 تواصل معنا عبر واتساب\r\n    </a>\r\n  </div>\r\n\r\n</body>\r\n</html>', NULL, 6, NULL, '.', NULL, '1729665253-Screenshot 2024-10-22 152121.png', NULL, NULL, NULL, NULL, 1, 1, '2024-07-24 04:27:50', '2026-02-21 00:39:24'),
(258, 51, 'أسرار البدء بتجارة و زيادة المتابعين - wolf station', 'يوفر  wolf statiion كتب التجارة الألكترونية للمهتمين بعمل بيزنس خاص فيهم الكترونيا بأسعار رمزية وفي متناول الجميع', 'Keyword Text ÙƒØªØ§Ø¨ noor book book noor ktobati foulabook books arab www noor book com amazon books arabic book4arab books4arab com foulabook com fulla book internet archive arabic books kitab blog kitab sawti apk kitab waraqat kotobati com ktaab ktaab com madany books noor book apk noor book app power book arabic tahmil kitab the secret book arabic www noor bookpercy jackson book bookstore good reads goosebumps z library book store near me all the light we cannot see red white and royal blue kindle unlimited a court of thorns and roses diary of a wimpy kid 48 laws of power library genesis it ends with us colleen hoover dr seuss the great gatsby all quiet on the western front book throne of glass dog man captain underpants apples never fall wheel of time atomic habits kindle direct publishing beautiful disaster game of thrones books haunting adeline wings of fire bridgerton books hatchet fahrenheit 451 warrior cats pippi longstocking dune book turtles all the way down to kill a mockingbird colleen hoover', 'أسرار البدء بتجارة و زيادة المتابعين 📖', '<!DOCTYPE html>\r\n<html lang=\"ar\" dir=\"rtl\">\r\n<head>\r\n  <meta charset=\"UTF-8\">\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n  <title>📘 أسرار البدء بتجارة و زيادة المتابعين</title>\r\n  <meta name=\"description\" content=\"دليلك العملي للبدء بتجارة دعم الحسابات الرقمية وزيادة المتابعين بأقل تكلفة وأعلى ربح.\">\r\n  <style>\r\n    * {\r\n      box-sizing: border-box;\r\n    }\r\n\r\n    html, body {\r\n      width: 100%;\r\n      overflow-x: hidden;\r\n      margin: 0;\r\n      padding: 0;\r\n      direction: rtl;\r\n      text-align: right;\r\n      background-color: #000;\r\n      color: #f2f2f2;\r\n      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;\r\n      padding: 20px;\r\n    }\r\n\r\n    .card {\r\n      background-color: #111;\r\n      border: 2px solid gold;\r\n      border-radius: 10px;\r\n      padding: 20px;\r\n      margin-bottom: 20px;\r\n    }\r\n\r\n    .card h2 {\r\n      color: gold;\r\n      font-size: 20px;\r\n      margin-bottom: 10px;\r\n    }\r\n\r\n    .card ul {\r\n      list-style-type: disc;\r\n      padding-right: 20px;\r\n      margin: 0;\r\n    }\r\n\r\n    .card ul li {\r\n      margin-bottom: 8px;\r\n      color: #fff;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .card p {\r\n      margin: 8px 0;\r\n      line-height: 1.7;\r\n    }\r\n\r\n    .whatsapp-button {\r\n      background-color: #25D366;\r\n      color: white;\r\n      border: 2px solid #128C7E;\r\n      text-decoration: none;\r\n      font-weight: bold;\r\n      display: inline-block;\r\n      padding: 12px 25px;\r\n      border-radius: 10px;\r\n      font-size: 16px;\r\n      text-align: center;\r\n      transition: all 0.3s ease;\r\n      display: block;\r\n      max-width: 300px;\r\n      margin: 30px auto 0;\r\n    }\r\n\r\n    .whatsapp-button:hover {\r\n      background-color: #128C7E;\r\n      transform: scale(1.05);\r\n    }\r\n\r\n    @media (max-width: 600px) {\r\n      body {\r\n        padding: 10px;\r\n      }\r\n\r\n      .card {\r\n        padding: 15px;\r\n      }\r\n\r\n      .card h2 {\r\n        font-size: 18px;\r\n      }\r\n\r\n      .whatsapp-button {\r\n        width: 100%;\r\n        font-size: 18px;\r\n        padding: 12px 0;\r\n      }\r\n    }\r\n  </style>\r\n</head>\r\n<body>\r\n\r\n  <div class=\"card\">\r\n    <h2>📘 وصف الكتاب: أسرار البدء بتجارة و زيادة المتابعين</h2>\r\n    <ul>\r\n      <li>💼 يقدم لك خارطة طريق كاملة لبدء مشروع بيع خدمات المتابعين بدون رأس مال كبير.</li>\r\n      <li>🔍 يعلمك كيف تراقب المنافسين وتختار خدماتك وتحدد الأسعار بناءً على السوق.</li>\r\n      <li>🛒 يشرح خطوة بخطوة طريقة إنشاء متجر إلكتروني احترافي على منصة \"سلة\".</li>\r\n      <li>📸 يعلّمك كيف تصمم صور منتجات جذابة وتبني هوية بصرية مميزة لمتجرك.</li>\r\n      <li>📣 يحتوي على حلول لتجاوز مشكلة رفض الإعلانات ويعطيك استراتيجيات تسويق ذكية ومجربة.</li>\r\n    </ul>\r\n  </div>\r\n\r\n  <div class=\"card\">\r\n    <h2>💳 معلومات الدفع واستلام الكتاب</h2>\r\n    <p>💰 بعد الدفع، سيتم تحويلك تلقائيًا إلى صفحة تحتوي على زر لتحميل الكتاب بصيغة PDF.</p>\r\n    <p>📩 كما سيتم إرسال رابط التحميل إلى بريدك الإلكتروني لتحتفظ به وتعود إليه متى شئت.</p>\r\n    <p>⚠️ لا تغلق صفحة الدفع قبل ظهور زر التحميل لضمان استلام الملف.</p>\r\n  </div>\r\n\r\n  <div class=\"card\" style=\"text-align: center;\">\r\n    <p>📚 <strong>Wolf Station</strong> – مشروعك الرقمي يبدأ بخطوة… والباقي أسرار في هذا الكتاب.</p>\r\n  </div>\r\n\r\n  <a href=\"https://wa.me/962796650208\" target=\"_blank\" class=\"whatsapp-button\">\r\n    💬 الدعم الفني – اضغط هنا للتواصل عبر واتساب\r\n  </a>\r\n\r\n</body>\r\n</html>', NULL, 31, NULL, '.', NULL, '1729499261-QIxYxVjF3eEokj5yxUg7BcHG9IgzQFjiaxdJu3g2.png', NULL, '&nbsp;', '&nbsp;', NULL, 1, 1, '2024-07-24 04:27:53', '2026-02-24 21:28:12'),
(506, 105, 'بوستر محمد صلاح بتصميم احترافي وجودة طباعة عالية لديكور الغرف والمكاتب', 'بوستر محمد صلاح بتصميم رياضي وجودة طباعة عالية مع ألوان واضحة وتفاصيل دقيقة، مناسب للغرف والمكاتب وزوايا الجيمنج، ويمنح المكان لمسة كروية مميزة لعشاق كرة القدم جدًا.', 'بوستر محمد صلاح, محمد صلاح, بوستر كرة قدم, بوسترات رياضية, Mohamed Salah poster, football wall poster', 'بوستر محمد صلاح تصميم رياضي بجودة طباعة عالية', '<p>بوستر محمد صلاح بتصميم رياضي مميز لعشاق كرة القدم، مطبوع بجودة عالية وألوان واضحة تضيف لمسة كروية أنيقة للمكان.</p><p><br></p><p>هذا البوستر مناسب لديكور:</p><p>- غرف الشباب</p><p>- المكاتب</p><p>- زوايا الجيمنج</p><p>- المساحات الرياضية</p><p><br></p><p>مميزات المنتج:</p><p>- تصميم رياضي جذاب لمحبي محمد صلاح</p><p>- جودة طباعة عالية وتفاصيل واضحة</p><p>- ألوان مميزة تعطي شكل أنيق على الحائط</p><p>- مناسب كهدية لعشاق كرة القدم</p><p>- سهل التنسيق مع ديكور الغرفة أو المكتب</p><p><br></p><p>إذا كنت تبحث عن قطعة ديكور رياضية تعبر عن شغفك بكرة القدم، فإن بوستر محمد صلاح اختيار ممتاز يضيف طابع مميز وعصري للمكان.</p>', NULL, 0, NULL, 'mohamed-salah-poster', NULL, '1771969047_main.jpg', NULL, NULL, NULL, NULL, 1, 0, '2026-02-24 20:44:03', '2026-02-24 23:37:27'),
(507, 105, 'بوستر كريستيانو رونالدو بتصميم احترافي وجودة طباعة عالية لديكور الغرفة', 'بوستر كريستيانو رونالدو بتصميم رياضي مميز وجودة طباعة وألوان واضحة وتفاصيل دقيقة، مناسب للغرف والمكاتب وزوايا الجيمنج، ويمنح المكان لمسة كروية جذابة لعشاق الكرة جدا.', 'بوستر كريستيانو رونالدو, كريستيانو رونالدو, CR7 poster, بوستر كرة قدم, بوسترات رياضية, بوستر لاعب كرة قدم, Cristiano Ronaldo poster', 'بوستر كريستيانو رونالدو تصميم رياضي بجودة طباعة عالية', '<p>بوستر كريستيانو رونالدو بتصميم رياضي مميز لعشاق كرة القدم، مطبوع بجودة عالية وألوان واضحة تضيف لمسة كروية أنيقة للمكان.</p><p><br></p><p>مناسب لديكور:</p><p>- الغرف</p><p>- المكاتب</p><p>- زوايا الجيمنج</p><p>- المساحات الرياضية</p><p><br></p><p>مميزات المنتج:</p><p>- تصميم رياضي جذاب لعشاق كريستيانو رونالدو</p><p>- جودة طباعة ممتازة وتفاصيل واضحة</p><p>- ألوان مميزة تعطي شكل أنيق على الحائط</p><p>- مناسب كهدية لعشاق كرة القدم</p><p>- سهل التنسيق مع ديكور الغرفة أو المكتب</p>', NULL, 0, NULL, 'cristiano-ronaldo-poster', NULL, '1771971143_main.jpg', '1771971143_des.jpg', NULL, NULL, NULL, 1, 0, '2026-02-25 00:12:23', '2026-02-25 00:12:23');

-- --------------------------------------------------------

--
-- Table structure for table `post_options`
--

DROP TABLE IF EXISTS `post_options`;
CREATE TABLE `post_options` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(50) NOT NULL,
  `depends_on_option_id` bigint(20) UNSIGNED DEFAULT NULL,
  `depends_on_value` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `post_options`
--

INSERT INTO `post_options` (`id`, `post_id`, `type`, `depends_on_option_id`, `depends_on_value`, `is_active`, `created_at`, `updated_at`, `name`) VALUES
(166, 258, 'select', NULL, NULL, 1, '2026-01-08 00:56:27', '2026-01-08 02:03:44', 'وافق عالشروط 100 مرة'),
(167, 258, 'input', NULL, NULL, 1, '2026-01-08 01:06:10', '2026-01-08 01:06:10', 'دخل جيميلك'),
(168, 258, 'options', NULL, NULL, 1, '2026-01-08 02:05:01', '2026-01-08 02:05:01', 'اختر من متعدد'),
(169, 257, 'options', NULL, NULL, 1, '2026-01-11 11:15:26', '2026-01-11 11:15:26', 'اختر من متعدد'),
(170, 258, 'options', NULL, NULL, 1, '2026-01-31 18:49:11', '2026-01-31 18:49:11', 'اختر من المدرسين'),
(171, 506, 'options', NULL, NULL, 1, '2026-02-24 23:04:46', '2026-02-24 23:04:46', 'اختر المشغل'),
(172, 507, 'select', NULL, NULL, 1, '2026-02-25 00:34:50', '2026-02-25 00:34:50', 'اختر الفريم'),
(173, 507, 'options', 172, 'فريم خشبي', 1, '2026-02-25 00:38:14', '2026-02-25 00:38:14', 'اختر المقاس'),
(174, 507, 'options', 172, 'فريم زجاجي', 1, '2026-02-25 00:40:02', '2026-02-25 00:40:02', 'اختر المقاس');

-- --------------------------------------------------------

--
-- Table structure for table `post_options_input`
--

DROP TABLE IF EXISTS `post_options_input`;
CREATE TABLE `post_options_input` (
  `id` bigint(20) NOT NULL,
  `post_option_id` bigint(20) UNSIGNED NOT NULL,
  `name` longtext NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post_options_input`
--

INSERT INTO `post_options_input` (`id`, `post_option_id`, `name`, `updated_at`, `created_at`) VALUES
(2, 167, 'ادخل الجيميل هنا', '2026-02-16 03:10:17', '2026-02-16 03:10:17');

-- --------------------------------------------------------

--
-- Table structure for table `post_options_option`
--

DROP TABLE IF EXISTS `post_options_option`;
CREATE TABLE `post_options_option` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_option_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `post_options_option`
--

INSERT INTO `post_options_option` (`id`, `post_option_id`, `name`, `price`, `created_at`, `updated_at`) VALUES
(104, 169, 'كورس للمبتدئين', 20.00, '2026-01-11 11:15:26', '2026-01-11 11:15:26'),
(105, 169, 'كورس للمحترفين', 50.00, '2026-01-11 11:15:26', '2026-01-11 11:15:26'),
(112, 168, 'كورس للمبتدئين', 10.00, '2026-02-16 01:10:23', '2026-02-16 01:10:23'),
(113, 168, 'كورس للمحترفين', 30.00, '2026-02-16 01:10:23', '2026-02-16 01:10:23'),
(114, 168, 'كورس للمتوسطين', 20.00, '2026-02-16 01:10:23', '2026-02-16 01:10:23'),
(115, 170, 'مدرس زياد', 1500.00, '2026-02-16 01:10:37', '2026-02-16 01:10:37'),
(116, 170, 'مدرس احمد', 200.00, '2026-02-16 01:10:37', '2026-02-16 01:10:37'),
(117, 170, 'مدرس محمود', 1000.00, '2026-02-16 01:10:37', '2026-02-16 01:10:37'),
(121, 171, 'بوستر زجاجي', NULL, '2026-02-24 23:06:15', '2026-02-24 23:06:15'),
(122, 171, 'بوستر خشبي', NULL, '2026-02-24 23:06:15', '2026-02-24 23:06:15'),
(123, 171, 'بوستر فينيل', NULL, '2026-02-24 23:06:15', '2026-02-24 23:06:15'),
(124, 173, '10 × 15 سم', 10.00, '2026-02-25 00:38:14', '2026-02-25 00:38:14'),
(125, 173, '15 × 20 سم', 20.00, '2026-02-25 00:38:14', '2026-02-25 00:38:14'),
(126, 173, '20 × 30 سم', 30.00, '2026-02-25 00:38:14', '2026-02-25 00:38:14'),
(127, 173, '30 × 40 سم', 40.00, '2026-02-25 00:38:14', '2026-02-25 00:38:14'),
(128, 174, '15 × 20 سم', 10.00, '2026-02-25 00:40:02', '2026-02-25 00:40:02'),
(129, 174, '15 × 20 سم', 20.00, '2026-02-25 00:40:02', '2026-02-25 00:40:02'),
(130, 174, '20 × 30 سم', 30.00, '2026-02-25 00:40:02', '2026-02-25 00:40:02'),
(131, 174, '30 × 40 سم', 40.00, '2026-02-25 00:40:02', '2026-02-25 00:40:02');

-- --------------------------------------------------------

--
-- Table structure for table `post_options_select`
--

DROP TABLE IF EXISTS `post_options_select`;
CREATE TABLE `post_options_select` (
  `id` bigint(20) NOT NULL,
  `post_option_id` bigint(20) UNSIGNED NOT NULL,
  `name` longtext NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post_options_select`
--

INSERT INTO `post_options_select` (`id`, `post_option_id`, `name`, `updated_at`, `created_at`) VALUES
(9, 166, 'الشرط الاول موافقة محمد بشندي', '2026-02-16 03:10:09', '2026-02-16 03:10:09'),
(10, 166, 'الشرط التاني موافقة صاحب الموقع', '2026-02-16 03:10:09', '2026-02-16 03:10:09'),
(11, 166, 'الشرط التالت موافقة مدير المواقع', '2026-02-16 03:10:09', '2026-02-16 03:10:09'),
(12, 172, 'فريم خشبي', '2026-02-25 00:34:50', '2026-02-25 00:34:50'),
(13, 172, 'فريم زجاجي', '2026-02-25 00:34:50', '2026-02-25 00:34:50'),
(14, 172, 'فريم معدني', '2026-02-25 00:34:50', '2026-02-25 00:34:50'),
(15, 172, 'فريم بلاستيكي', '2026-02-25 00:34:50', '2026-02-25 00:34:50');

-- --------------------------------------------------------

--
-- Table structure for table `prices`
--

DROP TABLE IF EXISTS `prices`;
CREATE TABLE `prices` (
  `price_id` int(50) UNSIGNED NOT NULL,
  `currencie_id` bigint(20) UNSIGNED NOT NULL,
  `post_id` int(50) DEFAULT NULL,
  `cost` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` varchar(200) DEFAULT NULL,
  `created_at` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `prices`
--

INSERT INTO `prices` (`price_id`, `currencie_id`, `post_id`, `cost`, `is_active`, `updated_at`, `created_at`) VALUES
(24, 23, 246, '20', 1, '2025-12-30 03:17:14', '2025-12-30 03:17:14'),
(25, 14, 246, '2000', 1, '2025-12-30 03:33:41', '2025-12-30 03:22:01'),
(26, 1, 246, '1', 1, '2025-12-30 13:10:10', '2025-12-30 13:10:10'),
(27, 15, 246, '5', 1, '2025-12-30 13:10:53', '2025-12-30 13:10:53'),
(28, 17, 246, '60', 1, '2025-12-30 13:11:12', '2025-12-30 13:11:12'),
(29, 22, 246, '50', 1, '2025-12-30 13:11:35', '2025-12-30 13:11:35'),
(30, 26, 246, '3', 1, '2025-12-30 13:12:13', '2025-12-30 13:12:13'),
(31, 27, 246, '100', 1, '2025-12-30 13:12:36', '2025-12-30 13:12:36'),
(32, 28, 246, '2', 1, '2025-12-30 13:12:58', '2025-12-30 13:12:58'),
(33, 29, 246, '23', 0, '2025-12-31 14:53:05', '2025-12-30 13:13:19'),
(34, 1, 236, '45', 1, '2026-02-17 06:53:12', '2026-02-17 06:53:12'),
(35, 1, 256, '500', 1, '2026-02-17 07:02:30', '2026-02-17 07:02:30'),
(36, 14, 256, '705.5', 1, '2026-02-17 07:02:30', '2026-02-17 07:02:30'),
(37, 15, 256, '136.15', 1, '2026-02-17 07:02:30', '2026-02-17 07:02:30'),
(38, 17, 256, '135.1', 1, '2026-02-17 07:02:30', '2026-02-17 07:02:30'),
(39, 22, 256, '10.25', 1, '2026-02-17 07:02:30', '2026-02-17 07:02:30'),
(40, 23, 256, '133.25', 1, '2026-02-17 07:02:30', '2026-02-17 07:02:30'),
(41, 26, 256, '51.35', 1, '2026-02-17 07:02:30', '2026-02-17 07:02:30'),
(42, 27, 256, '104.72804', 1, '2026-02-17 07:02:30', '2026-02-17 07:02:30'),
(43, 28, 256, '137.1', 1, '2026-02-17 07:02:30', '2026-02-17 07:02:30'),
(44, 29, 256, '1298.5', 1, '2026-02-17 07:02:30', '2026-02-17 07:02:30'),
(45, 1, 506, '500', 1, '2026-02-25 00:22:47', '2026-02-25 00:22:47'),
(46, 1, 507, '1000', 1, '2026-02-25 00:23:12', '2026-02-25 00:23:12');

-- --------------------------------------------------------

--
-- Table structure for table `product_vitals`
--

DROP TABLE IF EXISTS `product_vitals`;
CREATE TABLE `product_vitals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `parent_value` varchar(255) DEFAULT NULL,
  `ui_type` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `is_required` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

DROP TABLE IF EXISTS `promotions`;
CREATE TABLE `promotions` (
  `promotion_id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `count` varchar(255) DEFAULT NULL,
  `pay` varchar(255) DEFAULT NULL,
  `start` varchar(255) DEFAULT NULL,
  `end` varchar(255) DEFAULT NULL,
  `shoo` varchar(255) DEFAULT NULL,
  `instok` varchar(255) DEFAULT NULL,
  `updated` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions` (`promotion_id`, `plan_id`, `user_id`, `count`, `pay`, `start`, `end`, `shoo`, `instok`, `updated`, `created_at`, `updated_at`) VALUES
(34, 13, 150, NULL, NULL, NULL, NULL, '0', '0', '1769978867', '2026-02-01 18:47:47', '2026-02-01 18:47:47'),
(35, 13, 153, NULL, NULL, NULL, NULL, '0', '0', '1771939639', '2026-02-24 15:27:19', '2026-02-24 15:27:19');

-- --------------------------------------------------------

--
-- Table structure for table `selects`
--

DROP TABLE IF EXISTS `selects`;
CREATE TABLE `selects` (
  `select_id` bigint(20) UNSIGNED NOT NULL,
  `post_con_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `shoo` varchar(255) DEFAULT NULL,
  `instok` varchar(255) DEFAULT NULL,
  `updated` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `selects`
--

INSERT INTO `selects` (`select_id`, `post_con_id`, `name`, `shoo`, `instok`, `updated`, `created_at`, `updated_at`) VALUES
(1, 148, 'عرض جديد', '1', '1', '1', '2025-07-17 11:17:43', '2025-07-17 11:17:43'),
(2, 150, 'مشتركين قنوات انستغرام', '1', '1', '1', '2025-07-30 23:17:17', '2025-07-30 23:25:24');

-- --------------------------------------------------------

--
-- Table structure for table `sellers`
--

DROP TABLE IF EXISTS `sellers`;
CREATE TABLE `sellers` (
  `seller_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `pass` varchar(255) DEFAULT NULL,
  `vlcod` varchar(255) DEFAULT NULL,
  `onlin` varchar(255) DEFAULT NULL,
  `shoo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0W9ciZzYNpU972CKfzGjqjyNIkHQOzME55Qq09GD', NULL, '5.39.1.243', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoiMHljcEVLWjN1VHhBd2ZaVlN6OFZFbHBxUmF3d1RjSnBtUTBxTkdUUyI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czo0MToiaHR0cHM6Ly93b2xmc3RhdGlvbi1zdG9yZS5jb20vY2F0ZWdvcnkvMjUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772060638),
('3ChuCxKsXAu2XvQJCU7soH3fK6G57LBO0PN1ihyc', NULL, '197.160.155.5', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR08xQ2RyWlJDb2RnY0lIWHh4VWFNelJLSzdZQTdhV0w4TnJrZG5mYiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDQ6Imh0dHBzOi8vd3d3LndvbGZzdGF0aW9uLXN0b3JlLmNvbS91c2VyL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772063919),
('7ekoAPu3b6nUSSaPXlJf8FUgopON79uQyupZswf0', NULL, '66.249.93.2', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQnljZzQ1V3FKT3dhaE8yWjFMM1N6cEpWZnYzcmtRWUM1Nk81UEFkVSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vd3d3LndvbGZzdGF0aW9uLXN0b3JlLmNvbS9zZWFyY2g/c2VhcmNoPVUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772044509),
('7w03yXY64wo161SeHeNKnyPXtkityvdS8c4CX57m', NULL, '64.23.239.51', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoib2RTcTFqWVpabHpaVk10djkxT2FNY0hJVEJMdFNTd1lxTTlpdWc1SyI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyOToiaHR0cHM6Ly93b2xmc3RhdGlvbi1zdG9yZS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772045555),
('8dzjkDfKtqfH46iUYyS5SoIsxWbXKRc5RmVwXx6F', NULL, '176.31.139.21', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoiOWd1R3dEVXZ3Vm1EaW1UdDBqVVg3YTdHaEZvamZwRWdoY2tkRW8zTyI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoxNzM6Imh0dHBzOi8vd29sZnN0YXRpb24tc3RvcmUuY29tL3Byb2R1Y3QvJUQ4JUE3JUQ5JTk1JUQ4JUI3JUQ5JTg0JUQ4JUE3JUQ5JTgyLSVEOCVBNyVEOSU4NCVEOSU4NSVEOSU4NiVEOCVBQSVEOCVBQy0lRDklODElRDklOEEtJUQ4JUE3JUQ5JTg0JUQ4JUIzJUQ5JTg4JUQ5JTgyLSVGMCU5RiU5MyU5Ni5odG1sIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772047317),
('a72HJsTIrKFkUPSGNtiY1t5usYrAtoSCHL1UmIyz', NULL, '66.249.88.166', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoibnQ0QjNvZDhqRzB0aG1iMVV6Y0FtbW1SZFpzMTF6a3dnUDd3b3YwbiI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozMzoiaHR0cHM6Ly93d3cud29sZnN0YXRpb24tc3RvcmUuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772044335),
('C1wCEmcHQiRifkNO0asdK7NCgkGx6KeZBGRWNzoQ', NULL, '105.199.240.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoicVBpS1F6SlhKR0RFTHNsb2I3WjZKUDBEUW8xOVNnWnlKakdaZzBCaCI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyOToiaHR0cHM6Ly93b2xmc3RhdGlvbi1zdG9yZS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772037988),
('cfkTABDW5sww3zzrNzDzZ6ksttGauiaAQx2g10mW', NULL, '66.249.93.14', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoiWTZrcm82ZHFEM1VSazFJMnh2MU03bWZpemtTSkJpanNkTlU3OTBoZyI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozMzoiaHR0cHM6Ly93d3cud29sZnN0YXRpb24tc3RvcmUuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772044491),
('Dx0u69COJUUqvaFnBH93Hs3uVVUZjA3MLvi6LiPB', NULL, '74.125.210.71', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibXpDdzRaeHM3Z1ZiZTRZTHRRazVPV0xObndiRXgzUGh5MFZrV2xjcCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vd3d3LndvbGZzdGF0aW9uLXN0b3JlLmNvbS9zZWFyY2g/c2VhcmNoPVUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772044510),
('E62U9Yo1SOIljMfgY0ZxkUnM7m5W0khXC34hKdTJ', NULL, '154.223.206.247', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:123.0) Gecko/20100101 Firefox/123.0 Config/91.2.2121.13', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoiUXliZjhpdnJlU1hqT0ZJUXFQZE5wdDVEd2c2QXlkSEpwMWpvaDVoTSI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyOToiaHR0cHM6Ly93b2xmc3RhdGlvbi1zdG9yZS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772074133),
('FbdlDubkjIeKI8UMQsp6NHCLlPngoXdAhQJE1qVG', NULL, '41.36.38.142', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoieVZ1MlFqN3VmUzhSWXdCbjdOT1ZpR2h4YllEc003bEc1R29XQzJJWSI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyOToiaHR0cHM6Ly93b2xmc3RhdGlvbi1zdG9yZS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772043232),
('Fjs1BRh2qGH6ktTy5ed751xXBbW1NAVVL8HghGjS', NULL, '51.75.236.158', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoiMlYzOEpUNFpzeWtKNUJ1TmNHOUtkVFREaEdKY21iWnpCNkFTSXhZTyI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoxODU6Imh0dHBzOi8vd29sZnN0YXRpb24tc3RvcmUuY29tL3Byb2R1Y3QvJUQ4JUE3JUQ5JTg0JUQ4JUFBJUQ4JUIzJUQ5JTg4JUQ5JThBJUQ5JTgyLSVEOSU4MSVEOSU4QS0lRDglQTclRDklODQlRDglQjMlRDklODglRDglQjQlRDglQTclRDklODQtJUQ5JTg1JUQ5JThBJUQ4JUFGJUQ5JThBJUQ4JUE3LSVGMCU5RiU5MyU5Ni5odG1sIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772048643),
('gGobQ67EnZprEpYa3vC5W0OyfyAiPmqfMtLU4aMf', NULL, '94.23.188.193', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoiTVRmbkoyRGtCVmZrRjExbVhFUmRyempJeVczak9pNG1oWVozeHpkWSI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoxOTE6Imh0dHBzOi8vd29sZnN0YXRpb24tc3RvcmUuY29tL3Byb2R1Y3QvJUQ4JUE3JUQ5JTg0JUQ4JUFBJUQ4JUIzJUQ5JTg4JUQ5JThBJUQ5JTgyLSVEOCVBNyVEOSU5NSVEOSU4NCVEOSU4OS0lRDglQTclRDklODQlRDglQUMlRDklOEElRDklODQtJUQ4JUE3JUQ5JTg0JUQ4JUFEJUQ4JUE3JUQ5JTg0JUQ5JThBLSVGMCU5RiU5MyU5Ni5odG1sIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772049155),
('ILvPHgSdYf2KoP5SAf2CcG0Os4xmUypD5S1PRjoV', NULL, '66.249.93.1', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZUs5eEFLM0lVUkt0cmp1VkxJcEdqQ1ZxSmprTDdYU21YOEExTUh4SyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDQ6Imh0dHBzOi8vd3d3LndvbGZzdGF0aW9uLXN0b3JlLmNvbS91c2VyL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772044403),
('IrqBgT64aH7v06dONP9MM4smQI9I1K0HfJ46oVWH', 154, '2a01:9700:3971:5500:2870:640d:13a2:3322', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_2_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/408.0.868297084 Mobile/15E148 Safari/604.1', 'YToxMTp7czo2OiJfdG9rZW4iO3M6NDA6InE2OG1BNm12OFRYeWJ5NTZKYmZ5NGV3Q1VlSEVHUks0V1hjSFNObXUiO3M6MTE6Imxhbmd1YWdlX2lkIjtpOjE7czo0OiJyYW16IjtzOjI6IkFyIjtzOjEyOiJjdXJyZW5jaWVfaWQiO2k6MTtzOjE0OiJjdXJyZW5jaWVfbmFtZSI7czozOiJVU0QiO3M6MTQ6ImN1cnJlbmNpZV9jb3N0IjtzOjE6IjEiO3M6MTQ6ImN1cnJlbmNpZV9sb2dvIjtzOjM6IlVTRCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDc6Imh0dHBzOi8vd3d3LndvbGZzdGF0aW9uLXN0b3JlLmNvbS9hbGZhdG9vcmEvMjg4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTU0O3M6OToiY291bnRjYXJ0IjtpOjY7fQ==', 1772044519),
('Kt1ZJblv59jS8zUJfCDlehJGyObF1IDueCBYAwQM', NULL, '45.139.127.51', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoiUEM5T1BWSDFzejBSRXgxVnJxd1pyZzlhYVRHVUt2a1RFaGpaeUlNRCI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyOToiaHR0cHM6Ly93b2xmc3RhdGlvbi1zdG9yZS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772073424),
('LJcoPKsVbOZBuYE6Mk2WnaSfx2m8MmMktSAbipJP', NULL, '66.249.93.1', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiU0FnNGozOUpCYlFMUG9mZ0hxTjJnTVN3YUhzU1NSWktsS0xPZXBLdyI7czo3OiJzdWNjZXNzIjtzOjM3OiLYqtmFINiq2LrZitmK2LEg2KfZhNmE2LrYqSDYqNmG2KzYp9itIjtzOjY6Il9mbGFzaCI7YToyOntzOjM6Im5ldyI7YTowOnt9czozOiJvbGQiO2E6MTp7aTowO3M6Nzoic3VjY2VzcyI7fX1zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czo0OToiaHR0cHM6Ly93d3cud29sZnN0YXRpb24tc3RvcmUuY29tL2NoYW5nZS1sYW5ndWFnZSI7fX0=', 1772044334),
('lkN49zoCcJLawpPiRdmHVQaGysy2qZ322vB5F0mw', NULL, '106.219.161.188', 'Mozilla/5.0 (X11; Fedora; Linux x86_64; rv:114.0) Gecko/20100101 Firefox/114.0', 'YToxMjp7czo2OiJfdG9rZW4iO3M6NDA6IlJpcG5NdWlZb0FvNWU2VEtPaFJiSEE2RkJGQlhNN25xWjBqNTZINzgiO3M6MTE6Imxhbmd1YWdlX2lkIjtpOjE7czo0OiJyYW16IjtzOjI6IkFyIjtzOjEyOiJjdXJyZW5jaWVfaWQiO2k6MTtzOjE0OiJjdXJyZW5jaWVfbmFtZSI7czozOiJVU0QiO3M6MTQ6ImN1cnJlbmNpZV9jb3N0IjtzOjE6IjEiO3M6MTQ6ImN1cnJlbmNpZV9sb2dvIjtzOjM6IlVTRCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHBzOi8vd29sZnN0YXRpb24tc3RvcmUuY29tL2NvbnRhY3RfdXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjg6ImJvZHlfY3NzIjtzOjk6ImRhcmtfbW9kZSI7czo5OiJtb29uX2ljb24iO3M6NTA6Imh0dHBzOi8vd29sZnN0YXRpb24tc3RvcmUuY29tL2hvbWVjc3MvaW1nL21vb24ucG5nIjtzOjEzOiJsYW5ndWFnZV9uYW1lIjtzOjEwOiLYudix2KjZitipIjt9', 1772046725),
('MMTRagsil0RYOte5z7x7QbZNmZldP0tYz2wTeLFi', NULL, '37.59.204.147', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUHFkUVJucHlPWXhnWHRtR3RQNnp3Nk9CZ3RqM2ZHVWhWeXJWUFl5SSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vd29sZnN0YXRpb24tc3RvcmUuY29tL0Jsb2dob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772053208),
('ngiqOytpspsXbDMTMuEzGCTYRVpnKYaSoPGTOvyN', NULL, '66.249.93.14', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRE9qVXRWR3hYd3FXbkRtalBGU1BUMGprcXB2aDBuTmdETXROUW5tMiI7czo3OiJzdWNjZXNzIjtzOjM5OiLYqtmFINiq2LrZitmK2LEg2KfZhNi52YXZhNipINio2YbYrNin2K0iO3M6NjoiX2ZsYXNoIjthOjI6e3M6MzoibmV3IjthOjA6e31zOjM6Im9sZCI7YToxOntpOjA7czo3OiJzdWNjZXNzIjt9fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjQ5OiJodHRwczovL3d3dy53b2xmc3RhdGlvbi1zdG9yZS5jb20vY2hhbmdlLWN1cnJlbmN5Ijt9fQ==', 1772044491),
('nnXw0mhZnElzKfcPd7hduIh9LT8yxmwDatlYj8md', NULL, '66.249.93.14', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoidGtzSzFzeE94alNzb2hIOUs0TG52ekQzclVYZlFNclJJUmU1MjVjcSI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoxMzM6Imh0dHBzOi8vd3d3LndvbGZzdGF0aW9uLXN0b3JlLmNvbS9jYXRlZ29yeS8lRDglQTclRDklODQlRDglQjklRDglQTclRDglQTgtJUQ4JUE3JUQ5JTg0JUQ5JTgzJUQ4JUFBJUQ4JUIxJUQ5JTg4JUQ5JTg2JUQ5JThBJUQ4JUE5Lmh0bWwiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772044349),
('NPTAU8lXBVcu6SqLmBjgXF9YK4ItHrwgOCWdom4W', NULL, '66.249.93.1', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicEdJZkt5eDQwNzRYVUJzM2cwdFNJbVRvQ25UWGlIcmFQSFFZN3JGeCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vd3d3LndvbGZzdGF0aW9uLXN0b3JlLmNvbS9zZWFyY2g/c2VhcmNoPVUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772044509),
('O8f3Wd2k7MC3L0neBwaKD8v9959TyU1WT28mmYJn', NULL, '66.249.88.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoiNzJXV2l0b0FlTE1iYXhjdm9rT2xNdEo2TVBoYUM3dW9rWHRROVNhdiI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoxMzM6Imh0dHBzOi8vd3d3LndvbGZzdGF0aW9uLXN0b3JlLmNvbS9jYXRlZ29yeS8lRDglQTclRDklODQlRDglQjklRDglQTclRDglQTgtJUQ4JUE3JUQ5JTg0JUQ5JTgzJUQ4JUFBJUQ4JUIxJUQ5JTg4JUQ5JTg2JUQ5JThBJUQ4JUE5Lmh0bWwiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772044350),
('Oo22b2fC36qUOYXNh02zmvZUpkkXD52ByenS5msu', NULL, '66.249.93.14', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoiWEZnSVhjNTlHaDlZcFVGeW1XVjBmMFd5S1JGd0NEWEtOaE9yTFNJNyI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozMzoiaHR0cHM6Ly93d3cud29sZnN0YXRpb24tc3RvcmUuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772044496),
('pEiYipPfH0fis8gv73iwLg0D65Niy9ONjnLq8GdA', NULL, '5.39.109.183', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YToxMTp7czo2OiJfdG9rZW4iO3M6NDA6ImY2WURoZWk5ZUlUVmh6eW9qQjBqS2dVUG9HcjZEdUs5cjhxRktDNE0iO3M6ODoiYm9keV9jc3MiO3M6OToiZGFya19tb2RlIjtzOjk6Im1vb25faWNvbiI7czo1MDoiaHR0cHM6Ly93b2xmc3RhdGlvbi1zdG9yZS5jb20vaG9tZWNzcy9pbWcvbW9vbi5wbmciO3M6MTE6Imxhbmd1YWdlX2lkIjtpOjE7czo0OiJyYW16IjtzOjI6IkFyIjtzOjEyOiJjdXJyZW5jaWVfaWQiO2k6MTtzOjE0OiJjdXJyZW5jaWVfbmFtZSI7czozOiJVU0QiO3M6MTQ6ImN1cnJlbmNpZV9jb3N0IjtzOjE6IjEiO3M6MTQ6ImN1cnJlbmNpZV9sb2dvIjtzOjM6IlVTRCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vd29sZnN0YXRpb24tc3RvcmUuY29tL2Fib3V0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772051993),
('pejmoUMV3Lc0eJqTfmlGyRDN6uLaTs3dPY8kMgSu', NULL, '66.249.93.14', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidmN2RHYyR2VEcDdWWHE0bFFCaDZEZmlPMHFMWGtTQ0xYQzdIR2czayI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vd3d3LndvbGZzdGF0aW9uLXN0b3JlLmNvbS9jYXJ0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772044403),
('qO062pOZifG5kJgJOIjS6Lw4ovpCUqW20shTcQdU', NULL, '5.39.109.166', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoiTGRKemxtZjYwYXZJN0tJZVV4UHVieEZQYndaSEVHeHpaSVVvOWQ4eiI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czo0MToiaHR0cHM6Ly93b2xmc3RhdGlvbi1zdG9yZS5jb20vY2F0ZWdvcnkvNDEiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772059863),
('r1u8vjYweiezCELINxc68twe2xOUaIb2o1CM8Qiw', NULL, '41.36.38.142', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoicXRnZndNUHNHWG5XUXFmSHVsQjFjQkdPQXdyRnFrZXBCZ0pLQW9KRyI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyOToiaHR0cHM6Ly93b2xmc3RhdGlvbi1zdG9yZS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772042741),
('RbCGHzQ3InzSQog6ep7VrQtEOP4bH0BSyadeQtT5', NULL, '66.249.88.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoiTnp5ZWxjZmg2em0ydVp5S3h1OGVUTXE4Mk1sNWZ4bUFJZm1qeXJ0byI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoxMzM6Imh0dHBzOi8vd3d3LndvbGZzdGF0aW9uLXN0b3JlLmNvbS9jYXRlZ29yeS8lRDglQTclRDklODQlRDglQjklRDglQTclRDglQTgtJUQ4JUE3JUQ5JTg0JUQ5JTgzJUQ4JUFBJUQ4JUIxJUQ5JTg4JUQ5JTg2JUQ5JThBJUQ4JUE5Lmh0bWwiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772044350),
('rcBpdikbdw9IZDXO6itaYqbqSnpm6IwoCRIm2QXx', NULL, '102.187.235.155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoicFlBampZaGlXM3FoTVg3YWlONHRiakVGVFh1RVFvdUlOUG1KanpveCI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyOToiaHR0cHM6Ly93b2xmc3RhdGlvbi1zdG9yZS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772065224),
('RpmiyWVOdARlDbZXzTdZQba023nYXdUC5y3LfKXG', NULL, '192.71.2.171', 'Mozilla/5.0 (Windows NT 6.3; Win64; x64; rv:109.0) Gecko/20100101 Firefox/115', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoia05HUjdFV1FDSzVPZWxMeEVCUVVPeDF2dGFNbXFoNmJqT0p0U2FsZiI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyOToiaHR0cHM6Ly93b2xmc3RhdGlvbi1zdG9yZS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772067562),
('s9UbsfKrHcJimgDcH87FrNZEx27daoACeTJNWHtm', NULL, '2a02:4780:a:c0de::2', 'Go-http-client/2.0', 'YTo4OntzOjY6Il90b2tlbiI7czo0MDoieHd3QmtjcWZNeDZKakdYNUdBQkpjajlvUHY2blVzcUV5eUZxNlZrbSI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772064596),
('tHSpNYJuvMpDdUeDwTPrSj0Zet08SIxrfjSXKdzS', NULL, '176.31.139.0', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoiVEZuSDVkaFFsT2pyN25GeFM1WjFRSE9GV3BzalFDaExUbDlSNnkwTCI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoxMTc6Imh0dHBzOi8vd29sZnN0YXRpb24tc3RvcmUuY29tL2NhdGVnb3J5LyVEOCVBMyVEOCVCNCVEOCVBQSVEOCVCMSVEOCVBNyVEOSU4MyVEOCVBNyVEOCVBQS0lRDglQTMlRDklODYlRDklODUlRDklOEEuaHRtbCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1772050886),
('TvzH0yPwuLh7EZavwFcqzz2fISIOLO5RHDYzrmFy', NULL, '92.222.104.199', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YToxMTp7czo2OiJfdG9rZW4iO3M6NDA6ImtjZzBMOXlqb3BiT09CeGp2R2hJMkpaRVZzdmU0TFFTc041bXBac1ciO3M6ODoiYm9keV9jc3MiO3M6NDoicm9vdCI7czo5OiJtb29uX2ljb24iO3M6NDk6Imh0dHBzOi8vd29sZnN0YXRpb24tc3RvcmUuY29tL2hvbWVjc3MvaW1nL3N1bi5wbmciO3M6MTE6Imxhbmd1YWdlX2lkIjtpOjE7czo0OiJyYW16IjtzOjI6IkFyIjtzOjEyOiJjdXJyZW5jaWVfaWQiO2k6MTtzOjE0OiJjdXJyZW5jaWVfbmFtZSI7czozOiJVU0QiO3M6MTQ6ImN1cnJlbmNpZV9jb3N0IjtzOjE6IjEiO3M6MTQ6ImN1cnJlbmNpZV9sb2dvIjtzOjM6IlVTRCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vd29sZnN0YXRpb24tc3RvcmUuY29tL3NoYXJla2F0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772050381),
('UGst8COF0ddscjmrqcwY9paOxITFJIyWAPZ2DOXv', NULL, '204.101.161.15', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoidnRGQ0VrV09UelAzelBTVVFXWnRvSWZZajNicEVkTXgzcDFITVJ4SCI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyOToiaHR0cHM6Ly93b2xmc3RhdGlvbi1zdG9yZS5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772048306),
('uSTZbS24aqORuJgNk0PqRKf9xIW5K5M4TwQmIRrv', NULL, '66.249.93.14', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoiTFVkU3hRdkpNUGVkZUxEbDRXalN4ek54M25pWUlYYnUyV0tqU2t0SyI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozMzoiaHR0cHM6Ly93d3cud29sZnN0YXRpb24tc3RvcmUuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772044334),
('VctMYS26pVM9GZQX7wvcbuIbfQlNtP9zmAGrVYLp', 151, '102.187.235.155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YToyNjp7czo2OiJfdG9rZW4iO3M6NDA6IkNmNk13TEhRWUZWSHBMZEREMTc1OTBZb3NpS21pSG9rVXI2aktKdDMiO3M6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjM5OiJodHRwczovL3d3dy53b2xmc3RhdGlvbi1zdG9yZS5jb20vYWJvdXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxNTE7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6ImNvdW50Y2FydCI7aToxO3M6ODoiYWRtaW5faWQiO2k6NDtzOjU6ImVtYWlsIjtzOjE1OiJhZG1pbkBhZG1pbi5jb20iO3M6OToiaW1nX2FkbWluIjtzOjE5OiIxNzE2MzAyNjU1LWxvZ28ucG5nIjtzOjU6InBob25lIjtzOjExOiIwMTAyMjg5MTI2NCI7czoxMDoiYWRtaW5fbmFtZSI7TjtzOjQ6InBhc3MiO3M6OToiMTIzNDU2Nzg5IjtzOjEwOiJVc2VyLUFnZW50IjtzOjExMToiTW96aWxsYS81LjAgKFdpbmRvd3MgTlQgMTAuMDsgV2luNjQ7IHg2NCkgQXBwbGVXZWJLaXQvNTM3LjM2IChLSFRNTCwgbGlrZSBHZWNrbykgQ2hyb21lLzE0NS4wLjAuMCBTYWZhcmkvNTM3LjM2IjtzOjEwOiJzZXNzaW9uX2lkIjtzOjQwOiJWY3RNWVMyNnBWTTlHWlFYN3d2Y2J1SWJmUWxOdFA5em1BR3JWWUxwIjtzOjU6ImxvZ2luIjtzOjE6IjEiO3M6MTA6ImlwX2FkZHJlc3MiO3M6MTI6IjQxLjM2LjM4LjE0MiI7czo4OiJzZXR0aW5ncyI7TjtzOjEwOiJzZXR0aW5nX2lkIjtOO3M6MTE6InBlcm1pc3Npb25zIjthOjA6e31zOjg6ImJvZHlfY3NzIjtzOjk6ImRhcmtfbW9kZSI7czo5OiJtb29uX2ljb24iO3M6NTQ6Imh0dHBzOi8vd3d3LndvbGZzdGF0aW9uLXN0b3JlLmNvbS9ob21lY3NzL2ltZy9tb29uLnBuZyI7fQ==', 1772063929),
('vh3ozAFUPmNjL5zjD1c18zB4CXbVUJnzNpzyfmki', NULL, '66.249.93.14', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQ0FiWGJoTHFUQzNWSlBLZ0hwRWNVOHZLa3d3VG56UDNxTVlNakxaRyI7czo3OiJzdWNjZXNzIjtzOjM5OiLYqtmFINiq2LrZitmK2LEg2KfZhNi52YXZhNipINio2YbYrNin2K0iO3M6NjoiX2ZsYXNoIjthOjI6e3M6MzoibmV3IjthOjA6e31zOjM6Im9sZCI7YToxOntpOjA7czo3OiJzdWNjZXNzIjt9fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjQ5OiJodHRwczovL3d3dy53b2xmc3RhdGlvbi1zdG9yZS5jb20vY2hhbmdlLWN1cnJlbmN5Ijt9fQ==', 1772044496),
('WttDM5VOS0zV0L0fOSPf0LP0ipeGyCiLyCwXcYCz', NULL, '66.249.88.167', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoibzRPOWRZUnk0UHRtMVpOWTZ0enAwVXlyWHJvYzJCeVZOaHNCb0gxOCI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozMzoiaHR0cHM6Ly93d3cud29sZnN0YXRpb24tc3RvcmUuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772044335),
('x3DOtEi4SMlDT8E59GDO98AP4TLrMEXaS5XjToO4', NULL, '5.39.109.177', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoidVgwNFlYNE1PUXNYU1d4aTMwcVB0QnZYd0Z3NkVQZG5lRDZjdkI1YSI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoxNDE6Imh0dHBzOi8vd29sZnN0YXRpb24tc3RvcmUuY29tL3Byb2R1Y3QvJUQ4JUE3JUQ5JTg0JUQ4JUFFJUQ4JUFGJUQ4JUE3JUQ4JUI5LSVEOCVBNyVEOSU4NCVEOCVBQSVEOCVCMyVEOSU4OCVEOSU4QSVEOSU4MiVEOSU4QS0lRjAlOUYlOTMlOTYuaHRtbCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1772048015),
('yGhTCOIcSdVhTiDHBAhLmsqZefw1lxxtgcxojbjt', NULL, '51.75.236.153', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoib0FkR0ppNmRGV1puc3g4QUNkcVVabkJmTURYQWsxa0xIcnlxSWhTMCI7czoxMToibGFuZ3VhZ2VfaWQiO2k6MTtzOjQ6InJhbXoiO3M6MjoiQXIiO3M6MTI6ImN1cnJlbmNpZV9pZCI7aToxO3M6MTQ6ImN1cnJlbmNpZV9uYW1lIjtzOjM6IlVTRCI7czoxNDoiY3VycmVuY2llX2Nvc3QiO3M6MToiMSI7czoxNDoiY3VycmVuY2llX2xvZ28iO3M6MzoiVVNEIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyNDA6Imh0dHBzOi8vd29sZnN0YXRpb24tc3RvcmUuY29tL3Byb2R1Y3QvJUQ4JUEzJUQ4JUIzJUQ4JUIxJUQ4JUE3JUQ4JUIxLSVEOCVBNyVEOSU4NCVEOCVBQSVEOCVBQyVEOCVBNyVEOCVCMSVEOCVBOS0lRDklODgtJUQ4JUE3JUQ5JTg0JUQ4JUE1JUQ4JUI0JUQ4JUFBJUQ4JUIxJUQ4JUE3JUQ5JTgzJUQ4JUE3JUQ4JUFBLSVEOCVBNyVEOSU4NCVEOCVCMSVEOSU4MiVEOSU4NSVEOSU4QSVEOCVBOS0lRjAlOUYlOTMlOTYuaHRtbCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1772049697);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `setting_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shippings`
--

DROP TABLE IF EXISTS `shippings`;
CREATE TABLE `shippings` (
  `shipping_id` bigint(20) UNSIGNED NOT NULL,
  `home_id` bigint(20) UNSIGNED NOT NULL,
  `mohafza` varchar(255) DEFAULT NULL,
  `moda` varchar(255) DEFAULT NULL,
  `cost` varchar(255) DEFAULT NULL,
  `le` varchar(255) DEFAULT NULL,
  `shoo` varchar(255) DEFAULT NULL,
  `instok` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shippings`
--

INSERT INTO `shippings` (`shipping_id`, `home_id`, `mohafza`, `moda`, `cost`, `le`, `shoo`, `instok`, `created_at`, `updated_at`) VALUES
(1, 1, 'القاهرة', '2', '250', '1504', '1', '1', '2024-03-19 12:17:11', '2024-03-19 23:29:22');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `pass` varchar(255) DEFAULT NULL,
  `plan_id` int(255) DEFAULT NULL,
  `promotion_id` varchar(255) DEFAULT NULL,
  `coupon` varchar(255) DEFAULT NULL,
  `vlcod` varchar(255) DEFAULT NULL,
  `onlin` varchar(255) DEFAULT NULL,
  `shoo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `phone`, `img`, `pass`, `plan_id`, `promotion_id`, `coupon`, `vlcod`, `onlin`, `shoo`, `created_at`, `updated_at`) VALUES
(1, 'شهاب ', NULL, '01201010101010', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-04-24 14:28:14'),
(2, 'احمد', NULL, '01028774748239', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-04-24 14:28:16'),
(5, 'ziad', 'mohamed@gamil.com', '666666666666', '1753969525-WhatsApp Image 2025-07-06 at 16.17.33_8b623b07.jpg', 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', 9, '13', 'sdsd', '1', '1', '0', '2024-04-16 11:43:54', '2025-10-29 23:54:57'),
(6, 'ziad nabil', 'ziadnabil@gamil.com', '123234443', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', 0, NULL, NULL, '1', '0', '0', '2024-04-16 13:29:13', '2024-04-16 14:27:45'),
(7, 'Ahmed', 'ahmed@yahoo.com', '23212232222', '', '7f096400d1d8f9251642f743fabda30de7647cb3', 8, '11', '222222', '1', '0', '0', '2024-04-16 14:56:12', '2024-06-26 16:31:26'),
(8, 'new', 'new@yahoo.com', '222222222222', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, NULL, NULL, NULL, '0', NULL, '2024-04-17 14:38:00', '2024-04-24 12:45:41'),
(9, 'زياد', 'zuz@yahoo.com', '00010001', '1714316117-1714050588-1713872403-user.jpeg', 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', 1, '1', NULL, NULL, '0', NULL, '2024-04-21 08:20:53', '2024-05-01 13:39:58'),
(10, 'new1', 'new@gmail.com', '01126218414', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', 6, '17', '8553', NULL, '1', NULL, '2024-05-14 22:51:21', '2024-07-11 04:48:41'),
(11, 'Hatem bushnaq', 'hatembelaltalalbushnaq@gmail.com', '0788044858', NULL, '83bbf649a792a9bd5721249042ec9033fe6f1746', NULL, NULL, NULL, NULL, NULL, NULL, '2024-05-19 19:30:28', '2024-05-19 19:30:28'),
(12, 'hatem bushnaq', 'hatembushnaq.ps4@gmaill.com', '0300323030443', NULL, '7c222fb2927d828af22f592134e8932480637c0d', NULL, NULL, NULL, NULL, NULL, NULL, '2024-05-20 00:57:14', '2024-05-20 00:57:14'),
(13, 'Faris', 'Faris200672@gmail.com', '0776073595', NULL, 'b436cfda36a5d960ceb8e950d935deea1ea843d9', NULL, NULL, NULL, NULL, '1', NULL, '2024-05-20 16:54:14', '2024-05-20 16:54:20'),
(14, 'ziadd', 'ziadzia@gmail.com', '01154555544', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, NULL, NULL, NULL, '0', NULL, '2024-05-20 21:49:45', '2024-05-20 22:01:59'),
(15, 'ziad', 'zoz@gmail.com', '0441255', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, NULL, NULL, NULL, NULL, NULL, '2024-05-20 21:50:41', '2024-05-20 21:50:41'),
(16, 'nabil', 'mohha@gmail.com', '02355665', NULL, 'a7ea7615cfb5138c2eff0e580b1d9c76e4097a36', NULL, NULL, NULL, NULL, NULL, NULL, '2024-05-21 00:00:52', '2024-05-21 00:00:52'),
(17, 'ziadbb', 'ziadd@gmail.com', '01122233', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, NULL, NULL, NULL, '1', NULL, '2024-05-21 00:01:49', '2024-05-21 00:52:12'),
(18, 'ana', 'ana@gmail.com', '029383333', NULL, '9589b9b63274edaa1224592e8014593246a67bed', NULL, NULL, NULL, NULL, '1', NULL, '2024-05-21 00:12:06', '2024-05-21 00:15:26'),
(19, 'zezo', 'zezo@gmail.com', '0238383883', NULL, '7f096400d1d8f9251642f743fabda30de7647cb3', NULL, NULL, NULL, NULL, '0', NULL, '2024-05-21 00:17:29', '2024-05-21 00:49:50'),
(20, 'hatem', 'zaid123@gmail.com', '123456776544', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, NULL, NULL, NULL, '1', NULL, '2024-05-21 01:02:18', '2024-08-19 00:15:52'),
(21, 'abood', 'aboodqamar67@yahoo.com', '312412312', NULL, '9f8a81cb76bf611bfd254447653c864b95adbd77', NULL, NULL, NULL, NULL, '1', NULL, '2024-06-06 04:55:47', '2024-06-06 04:55:57'),
(22, 'belal bushnaq', 'hatembushnaq.fs4@gmaill.com', '0788021826', '1722000905-_e28fa927-ddb0-46f2-90d1-81423a862aec.jpg', 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, NULL, NULL, NULL, '1', NULL, '2024-06-11 04:27:01', '2024-08-03 22:27:44'),
(23, 'Htm bb', 'hajdhydh@gmail.com', '079976433657', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, NULL, NULL, NULL, '1', NULL, '2024-06-11 19:49:42', '2024-06-11 19:49:59'),
(24, 'Rakan', 'hijazeenrakan1@gmail.com', '0790260472', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, NULL, NULL, NULL, '1', NULL, '2024-07-10 00:05:54', '2024-07-10 00:06:06'),
(25, 'jojo', 'asdfghgfds@gmail.com', '2345676543567', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, NULL, NULL, NULL, '1', NULL, '2024-07-17 21:24:51', '2024-07-17 21:25:01'),
(26, 'Hatem', 'hatembushnaq11@gmail.com', '02737735737', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, NULL, NULL, NULL, '1', NULL, '2024-07-26 00:52:28', '2024-07-26 00:52:45'),
(27, 'sws', 'hatem_bushnaq@yahoo.com', '09876543', NULL, '01b307acba4f54f55aafc33bb06bbbf6ca803e9a', NULL, NULL, NULL, NULL, '1', NULL, '2024-07-28 23:33:32', '2024-07-28 23:34:58'),
(28, 'ahmad qadan', 'ahmadamjadqadan2005@gmail.com', '0790159914', '1722267880-OIG4.jpg', 'd8ff427d03b25fdb84c70ff70f0ba5fd82aefae2', NULL, NULL, NULL, NULL, '1', NULL, '2024-07-30 01:31:59', '2024-10-03 23:41:43'),
(29, 'Hatem Bushnaq', 'hatembushnaq.ps8@gmaill.com', '078445648044858', '1722796677-_9c204b9d-17df-4ca8-9c6f-c9bdd7c20c37.jpg', 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', 12, '29', '1222', NULL, '1', NULL, '2024-08-05 04:36:55', '2024-11-05 18:38:16'),
(30, 'Avneesh Freudenrich', 'ibbiilsiuz@solid-hamster.skin', '+17302308812', NULL, 'b71a94d92ec2432bb3dddaea92812f08d3f19dd5', NULL, NULL, NULL, NULL, NULL, NULL, '2024-08-18 00:35:40', '2024-08-18 00:35:40'),
(31, 'Hatem Bdawushnaq', '202310375@uop.edu.jo', '078804485823', NULL, '01b307acba4f54f55aafc33bb06bbbf6ca803e9a', NULL, NULL, NULL, NULL, '1', NULL, '2024-08-27 23:53:13', '2024-08-27 23:53:23'),
(32, 'Aya', 'youssefaya38@gmail.com', '01096338131', NULL, '61595c544aa8c9d7d3eb2f09ac3b3cf7a90e4430', NULL, NULL, NULL, NULL, '1', NULL, '2024-09-12 13:45:00', '2024-09-12 13:45:47'),
(33, 'Ahmed', 'shaatm70@gmail.com', '562514573', NULL, '5123d2b50206b9d20de8c633c40072ab1ed1b377', NULL, NULL, NULL, NULL, '1', NULL, '2024-09-23 12:04:02', '2024-09-23 12:06:37'),
(34, 'adeeb', 'adeebmusa408@gmail.com', '0566442442', NULL, '9a109fcc4913d3e38d08556ea478ce0c3caf9a0c', NULL, NULL, NULL, NULL, '1', NULL, '2024-10-04 05:54:46', '2024-10-04 21:08:47'),
(35, 'tcTlOUCemKg', 'ecopelandzv487@gmail.com', '6043179566', NULL, '47fbc238360db36fe19dac014b080a0969322f21', NULL, NULL, NULL, NULL, NULL, NULL, '2024-10-19 20:07:17', '2024-10-19 20:07:17'),
(36, 'FRLduBJE', 'konnoweis787@gmail.com', '6045824776', NULL, 'f361bd284242dc3e58a2dc977477c3a1df007f20', NULL, NULL, NULL, NULL, NULL, NULL, '2024-10-23 23:48:08', '2024-10-23 23:48:08'),
(37, 'Bader', 'bader.naser.shadid@gmail.com', '0798219122', NULL, '039c31dc4337b000a4e79f86574692fbea7cb5ae', NULL, NULL, NULL, NULL, '1', NULL, '2024-10-24 18:42:33', '2024-10-24 18:42:45'),
(38, 'Reem', 'pdkarllia@gmail.com', '52319243', NULL, 'a9dd480e998ea65505fcd29f8314b405301e1292', NULL, NULL, NULL, NULL, '1', NULL, '2024-10-26 11:17:06', '2024-10-26 11:17:32'),
(39, 'AwtnVYXDu', 'richardsonchendleri2000@gmail.com', '3554660752', NULL, 'c5f21066092f72b31b726bfad9c0d6148ba77c6f', NULL, NULL, NULL, NULL, NULL, NULL, '2024-10-27 11:42:35', '2024-10-27 11:42:35'),
(40, 'Muhammad', 'yousrymuhammad565@gmail.com', '1024457782', NULL, '7a1d5c8e9b2f6826710e06c225cbea8bd624a622', NULL, NULL, NULL, NULL, '1', NULL, '2024-11-06 23:15:51', '2024-11-06 23:17:02'),
(41, 'jXKpduYW', 'orwingmedi@yahoo.com', '2126966842', NULL, 'eb2bea1e30fd625539bbd17e411fc1619312926f', NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-07 05:03:33', '2024-11-07 05:03:33'),
(42, 'HjBtTjoV', 'ksamanhunpbylx@yahoo.com', '8492344864', NULL, 'ed4e6db98ae52dde3b7c92604b7dc87431fae586', NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-08 17:01:54', '2024-11-08 17:01:54'),
(43, 'zdgjrrSy', 'kerbarro@gmail.com', '3283485159', NULL, '2d03a885ecb7e6fe0061175e9d7820cfe56e4ff5', NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-09 15:13:35', '2024-11-09 15:13:35'),
(44, 'CqrmNuIlQF', 'pershousne2956@gmail.com', '6460742203', NULL, '34f6d92c4e0a157f098900a50c5f2ac2940d041d', NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-10 08:57:18', '2024-11-10 08:57:18'),
(45, 'dMYQtrweodH', 'oksto4brwvxs1@yahoo.com', '7687758034', NULL, '3a08e888bfc3d859c6a3c8b0339fff77f9f106d9', NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-11 02:24:46', '2024-11-11 02:24:46'),
(46, 'yLvXtpeTPkg', 'monadavilap8544@gmail.com', '5367605280', NULL, '029dec774f030c85bcbfd9c793e1e3ff810321c7', NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-11 20:09:28', '2024-11-11 20:09:28'),
(47, 'JcacgMgpnphe', 'enabxvixjk@yahoo.com', '5714150128', NULL, '357fad8c625d1487a6bbd25be7066a72ae798ec0', NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-12 14:56:41', '2024-11-12 14:56:41'),
(48, 'kGipKcCHBBZeko', 'djyliannhawkinsot391@gmail.com', '3083615357', NULL, 'a82495d320b9de568bbc6165027288fa2f568808', NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-12 15:12:48', '2024-11-12 15:12:48'),
(49, 'qEIWoBERprPUK', 'ouvgiebx7kzfjd@yahoo.com', '9304247565', NULL, 'd6de748aec8e03e163e87a01f185614f2fe6a82a', NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-13 13:46:39', '2024-11-13 13:46:39'),
(50, 'gmgDSQtQcW', 'teransp823@gmail.com', '4375339647', NULL, '22049488d5ca253720107eae0fe716bc0c23d4eb', NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-14 11:30:46', '2024-11-14 11:30:46'),
(51, 'oeYcQZtVTKyVC', 'leonklaide52@gmail.com', '2467316848', NULL, '9bb6cce199eb0de06acf69eeaec342b30d7d7554', NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-16 06:00:20', '2024-11-16 06:00:20'),
(52, 'eNTXtUdGopucGc', 'payneelsdonay@gmail.com', '2262080766', NULL, 'b799be9e8032aa5a88f53986fadd07d82d7fc25e', NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-17 02:21:08', '2024-11-17 02:21:08'),
(53, 'AbBpGyJVNVapYo', 'ghq0qlpnr@yahoo.com', '4982810758', NULL, '5944fc4b3ea083903e9f62c4b1f963860d10f488', NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-18 09:34:05', '2024-11-18 09:34:05'),
(54, 'Saddam Nawaf', 'saddam.saudi@gmail.com', '00962776214206', NULL, 'aeebb511452f3d67235d53e6c32b51eba55facb7', NULL, NULL, NULL, NULL, '1', NULL, '2024-11-19 14:54:57', '2024-11-19 14:55:13'),
(55, 'xpePKUGZGxQ', 'dpxhhixglxxykeew@yahoo.com', '3853228089', NULL, '41834bc2383f250b796ee24e4f7c9802e14e1484', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-06 04:04:10', '2025-02-06 04:04:10'),
(56, 'wwefwefwfwfwf', 'a1dmin@admin.com', '23243423423', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, NULL, NULL, NULL, '1', NULL, '2025-02-06 18:06:01', '2025-02-06 18:06:10'),
(57, 'KvTmlQOYzV', 'crescentai64oracle21ay@gmail.com', '5323415666', NULL, 'd2092e43e491dc1fceec6db6aaaf54b9beab1a69', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-07 04:54:36', '2025-02-07 04:54:36'),
(58, 'gPjqXjiHSImjWwC', 'fablee83pinnacleuo@gmail.com', '7178283351', NULL, 'd60fb90987a9179774983e878bd5a3dd4e2b31ef', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-08 11:12:09', '2025-02-08 11:12:09'),
(59, 'JTiTAgOan', 'mementooi78oracleoy@gmail.com', '2882379672', NULL, '24df0358680b99e605b326f42e624a665dbf26c1', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-09 23:56:18', '2025-02-09 23:56:18'),
(60, 'jTtOEMzwRLNxIZ', 'iaborealiaumbra69ay@gmail.com', '5878357887', NULL, '90e23a04343d5aedbfbae8fcc2f440e7cd9fed7e', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-11 14:39:13', '2025-02-11 14:39:13'),
(61, 'Hello', 'fwjpanme@do-not-respond.me', '949', NULL, 'f53601042d1e1bb2716b9d0a4724e108117a614f', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-13 11:08:19', '2025-02-13 11:08:19'),
(62, 'Alice', 'nfbwqaqr@do-not-respond.me', '988', NULL, 'f53601042d1e1bb2716b9d0a4724e108117a614f', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-13 11:08:19', '2025-02-13 11:08:19'),
(63, 'IqMRrfBEVZe', 'btimivommopt@yahoo.com', '6407407870', NULL, '18f2e5b3205418d323153a537ed6102cb9c7eaee', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-14 00:50:36', '2025-02-14 00:50:36'),
(64, 'tJBcTMvVkozNXo', 'qnoiygaj2bnejb@yahoo.com', '6860766280', NULL, '9f4df05ee1af6c453a829be6e8bc5902a7b19946', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-15 04:38:39', '2025-02-15 04:38:39'),
(65, 'cutmeswXsyhXRB', 'djakiariasl@gmail.com', '5137731228', NULL, '9c419c5ecfbcfd13ababe3c02348ae26bd0605d0', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-15 22:14:22', '2025-02-15 22:14:22'),
(66, 'HEfAFynG', 'cmidmm85@gmail.com', '4738992543', NULL, '819ff5894b266f3fc26c763ac7295eb747a3b8e5', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-16 14:10:50', '2025-02-16 14:10:50'),
(67, 'hnStCCLx', 'edisoaguhi26@gmail.com', '9236098181', NULL, 'fdd5bf1a4479f5020c1b04d37df7cafb863a0b61', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-17 06:40:39', '2025-02-17 06:40:39'),
(68, 'RYszEtomuccbQFa', 'sancdebro1@gmail.com', '3729244949', NULL, '40d6e398da8b68cb8c1fbc213d5e915eb80950e5', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-18 01:46:17', '2025-02-18 01:46:17'),
(69, 'tYHRRpaRNfd', 'gofotekep08@gmail.com', '5631432673', NULL, 'a3c977db19d620b82a43f8dd237a66d9b4ea366c', NULL, NULL, NULL, NULL, '0', NULL, '2025-02-19 14:31:54', '2025-02-19 14:32:26'),
(70, 'DJcrMPBZiiNHkWJ', 'filandrgayi47@gmail.com', '8917782755', NULL, 'aa608cadc96334c0e0eef07d9feaa0f82578aea9', NULL, NULL, NULL, NULL, '0', NULL, '2025-02-21 15:36:52', '2025-02-21 15:37:22'),
(71, 'jrxAmwJJ', 'fitzpatrickmadizin@gmail.com', '5879710538', NULL, '02ec265eb0cb2b1d95f5ca27c943ee268bf52e3f', NULL, NULL, NULL, NULL, '0', NULL, '2025-02-23 14:25:50', '2025-02-23 14:26:19'),
(72, 'TUqgleyEsYUkpe', 'onplqhji34glqvqr@yahoo.com', '6683742402', NULL, '8c752e57883a6194c08cdc5fceac4927090b87cc', NULL, NULL, NULL, NULL, '0', NULL, '2025-02-24 10:58:28', '2025-02-24 10:58:52'),
(73, 'ApdLZunLQAhacj', 'favatellabouard@yahoo.com', '5896179903', NULL, '13343fea12b14fd13b7e635c3978c67a7c591404', NULL, NULL, NULL, NULL, '0', NULL, '2025-02-25 08:31:26', '2025-02-25 08:31:51'),
(74, 'SXUkQXAIxUI', 'oyobsidianuy81legacy@gmail.com', '2572637823', NULL, '7b9c9c950f858b1ab531694244da09002a579ea7', NULL, NULL, NULL, NULL, '0', NULL, '2025-02-26 12:18:47', '2025-02-26 12:19:26'),
(75, 'LPwXDeApA', 'aobsidianhorizon57eo@gmail.com', '6733609281', NULL, 'c6996b07c13f22bfb0f75d99e4330d60cd9b36a0', NULL, NULL, NULL, NULL, '0', NULL, '2025-02-27 06:49:31', '2025-02-27 06:49:53'),
(76, 'duiOmzxuSbE', 'acevedobenediktj34@gmail.com', '5914408672', NULL, '2196abf9ae12b059add1aa6bc7f7140abb428707', NULL, NULL, NULL, NULL, '0', NULL, '2025-02-28 06:47:46', '2025-02-28 06:48:09'),
(77, 'AKDTAmBu', 'glubtvgywu@yahoo.com', '6391497420', NULL, '05dde726bad55fe58bb133181ab0965761193f14', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-01 03:07:15', '2025-03-01 03:07:44'),
(78, 'Hello', 'tonrkfdw@do-not-respond.me', '274', NULL, 'f53601042d1e1bb2716b9d0a4724e108117a614f', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-01 06:26:26', '2025-03-01 06:26:26'),
(79, 'TestUser', 'zlwdeceb@do-not-respond.me', '487', NULL, 'f53601042d1e1bb2716b9d0a4724e108117a614f', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-01 06:26:26', '2025-03-01 06:26:26'),
(80, 'TgqqeAhm', 'kellyadriank54@gmail.com', '7060579271', NULL, '4d6bbd74552a89fd6646b2aaffadb00fea3e75be', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-02 15:04:36', '2025-03-02 15:05:04'),
(81, 'PLkXbKzaBlbBgqE', 'cabvenj@gmail.com', '4516936912', NULL, 'fe9ccf957d096239c484661240f2ecb883f07b9c', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-03 05:56:27', '2025-03-03 05:56:52'),
(82, 'AbPsMMfZMWw', 'idetabd@gmail.com', '2848813209', NULL, 'c576ea728befe927141900d6e45cf87c79928518', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-04 01:48:18', '2025-03-04 01:48:39'),
(83, 'zfASJgfaZYXG', 'cmarlinrb@gmail.com', '5044710030', NULL, 'd1fa45ca9839f9baefa96fd52d8d1895a5d0de4d', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-05 00:53:40', '2025-03-05 00:54:07'),
(84, 'nbswULChQPN', 'fonzilt51@gmail.com', '6268528400', NULL, '91e0f3df72a1c01206a70d31123fb5977f7ac8b0', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-06 05:06:48', '2025-03-06 05:07:21'),
(85, 'DcJqfKguH', 'djadincje@gmail.com', '7697664795', NULL, '17f5a044f6e8c9b9cd6599956315a29087b6de60', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-08 13:02:49', '2025-03-08 13:03:20'),
(86, 'ertertert', 'asdasd@asdasd123', '2346456', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, NULL, 'ZDM', NULL, '1', NULL, '2025-03-08 18:15:05', '2025-10-08 21:17:54'),
(87, 'fOYMDEqWZNo', 'pdorisjf19@gmail.com', '3500539883', NULL, '39b82d2cfb7e7513a4edaaa5bcae54e1eb67eec5', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-12 10:25:33', '2025-03-12 10:26:06'),
(88, 'AFmpPjuaCIkMaWA', 'kassidijenningss5@gmail.com', '9401506300', NULL, '7ccf617f66e988822351e15606d06608d442924d', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-14 01:01:13', '2025-03-14 01:01:35'),
(89, 'JSjABzNRSSNXlq', 'bretacevedsn2005@gmail.com', '7134927093', NULL, 'fcb00660779a13c5ae8af99579e3be79cb6db2a1', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-14 22:21:42', '2025-03-14 22:22:26'),
(90, 'Ràven', 'xxtefoxx222@gmail.com', '0551004487', NULL, '55f4c00eaaaa835e58ac417ec8aa978cb49a3225', NULL, NULL, NULL, NULL, '1', NULL, '2025-03-16 11:24:10', '2025-03-16 11:24:26'),
(91, 'gopoiBep', 'walter_gary1993@yahoo.com', '5409446272', NULL, 'c9cbb1c94ed1770d84aff9e85e731e1df271dc98', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-16 14:12:02', '2025-03-16 14:12:36'),
(92, 'Hello', 'kjwuxafb@do-not-respond.me', '58', NULL, 'f53601042d1e1bb2716b9d0a4724e108117a614f', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-16 14:36:00', '2025-03-16 14:36:00'),
(93, 'TestUser', 'ozswyzex@do-not-respond.me', '147', NULL, 'f53601042d1e1bb2716b9d0a4724e108117a614f', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-16 14:36:00', '2025-03-16 14:36:00'),
(94, 'vFuFXBGTSvfji', 'cordon_colin269146@yahoo.com', '8219490566', NULL, '4e78d1aaca40899ba3c8efe65b234df1c73e6799', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-17 08:25:53', '2025-03-17 08:26:29'),
(95, 'wliGSKUXAw', 'schmuck_michael1997@yahoo.com', '7876911642', NULL, '988e410300b5050979fe13ae43865ca11c52f708', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-18 12:38:06', '2025-03-18 12:38:38'),
(96, 'KoZiFnnhOE', 'tvillahuff5@gmail.com', '4043362545', NULL, 'bf690071b2fc3f21c0fa5e8dc5ad35521f1bda19', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-19 17:21:42', '2025-03-19 17:22:07'),
(97, 'chidEPqkS', 'kellyfloellaeg92@gmail.com', '3944744075', NULL, '10c920be6564afb75710ccdcd332c009367de21f', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-20 20:45:04', '2025-03-20 20:45:39'),
(98, 'PcpLdrKjjwvfWN', 'colemanberniscq1989@gmail.com', '8244197000', NULL, '83f4c9145150c06822946e8792bbd1776cecc718', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-22 02:51:25', '2025-03-22 02:51:59'),
(99, 'IbHLsFfKiHFpAD', 'sheilahiq@gmail.com', '7545044097', NULL, '64f46c996a52cd37b240741156bf07f104addb28', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-22 17:54:35', '2025-03-22 17:55:23'),
(100, 'GfWLZXODvEDzp', 'freewolf.kent341323@yahoo.com', '6158412185', NULL, 'eb7996a22dc00b6fb25393d59e06a80b0bfd410b', NULL, NULL, NULL, NULL, '0', NULL, '2025-03-23 09:32:32', '2025-03-23 09:33:07'),
(101, 'Tamem Farraj', 'khamis.farraj.00@gmail.com', '0780757693', NULL, 'e789bcaf72548b7f150fddecabae67c5eb6f2778', NULL, NULL, NULL, NULL, '1', NULL, '2025-03-26 22:14:08', '2025-03-26 22:14:27'),
(102, 'osama amer', 'hussam.0595@gmail.com', '01013065586', NULL, '31c77c1cbc8d1c191de2d6e1ce911573ef87eab7', NULL, NULL, NULL, NULL, '1', NULL, '2025-03-28 16:52:49', '2025-03-28 16:53:01'),
(103, 'بصبصبلشثقا', 's92551820@gmail.com', '0786635707', NULL, '7abc2d6c112502c8d2a0b9382782ca319f111b37', NULL, NULL, NULL, NULL, NULL, NULL, '2025-04-06 01:57:17', '2025-04-06 01:57:17'),
(104, 'Hello', 'atjdjvwn@formtest.guru', '504', NULL, 'f53601042d1e1bb2716b9d0a4724e108117a614f', NULL, NULL, NULL, NULL, NULL, NULL, '2025-04-17 02:45:14', '2025-04-17 02:45:14'),
(105, 'Hello', 'omratuvj@formtest.guru', '673', NULL, 'f53601042d1e1bb2716b9d0a4724e108117a614f', NULL, NULL, NULL, NULL, NULL, NULL, '2025-04-17 02:45:14', '2025-04-17 02:45:14'),
(106, 'MyName', 'nditmllx@testing-your-form.info', '207', NULL, 'f53601042d1e1bb2716b9d0a4724e108117a614f', NULL, NULL, NULL, NULL, NULL, NULL, '2025-04-20 00:55:35', '2025-04-20 00:55:35'),
(107, 'John', 'mjuvsmav@testing-your-form.info', '176', NULL, 'f53601042d1e1bb2716b9d0a4724e108117a614f', NULL, NULL, NULL, NULL, NULL, NULL, '2025-04-20 00:55:35', '2025-04-20 00:55:35'),
(108, 'John', 'nzsbluzh@testing-your-form.info', '168', NULL, 'f53601042d1e1bb2716b9d0a4724e108117a614f', NULL, NULL, NULL, NULL, NULL, NULL, '2025-04-20 00:55:35', '2025-04-20 00:55:35'),
(109, 'mahmoud', 'le.avocat7@gmail.com', '01111630767', NULL, '67fca68df626fa1ccd672d5a68ae528360ceae84', NULL, NULL, NULL, NULL, '1', NULL, '2025-04-20 05:49:02', '2025-04-20 05:49:12'),
(110, 'sdfsdfsdf', 'sdfsdfsdfs@gmail.com', '96245796650208', NULL, '6f07d520035247fb33de85778fd25c7893704b11', NULL, NULL, NULL, NULL, '1', NULL, '2025-04-22 21:54:28', '2025-06-02 21:21:53'),
(111, 'geel tech', 'info@geeltech.com', '0777667765', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, NULL, NULL, NULL, '0', NULL, '2025-04-24 21:17:16', '2025-04-24 22:15:15'),
(112, 'Hello', 'tvvsojxt@formtest.guru', '441', NULL, 'f53601042d1e1bb2716b9d0a4724e108117a614f', NULL, NULL, NULL, NULL, NULL, NULL, '2025-05-03 14:53:39', '2025-05-03 14:53:39'),
(113, 'TestUser', 'kdrqwxtw@formtest.guru', '634', NULL, 'f53601042d1e1bb2716b9d0a4724e108117a614f', NULL, NULL, NULL, NULL, NULL, NULL, '2025-05-03 14:53:39', '2025-05-03 14:53:39'),
(114, 'mostafa mmm', 'tareqmordie@gmail.com', '0799106576', NULL, '6b3be2620660a1ad620acbeeb68392235517abae', NULL, NULL, NULL, NULL, '1', NULL, '2025-05-03 22:35:29', '2025-05-03 22:35:38'),
(115, 'Ismail Al-jawabreh', 'aljawabrehismail7@gmail.com', '0789878110', NULL, 'bfcdc1af355a53cfea5208bf01188355557779eb', NULL, NULL, NULL, NULL, '1', NULL, '2025-05-05 09:37:10', '2025-05-05 09:37:36'),
(116, 'Saif Raed', 'saif2909raedd@gmail.com', '0097455106212', NULL, '0d78dc9353894c231a745657f525fa35e2e93a66', NULL, NULL, NULL, NULL, NULL, NULL, '2025-05-10 18:28:53', '2025-05-10 18:28:53'),
(117, 'Hello', 'nkabtaiv@formtest.guru', '561', NULL, 'f53601042d1e1bb2716b9d0a4724e108117a614f', NULL, NULL, NULL, NULL, NULL, NULL, '2025-05-12 13:11:47', '2025-05-12 13:11:47'),
(118, 'John', 'gsaaxwng@formtest.guru', '88', NULL, 'f53601042d1e1bb2716b9d0a4724e108117a614f', NULL, NULL, NULL, NULL, NULL, NULL, '2025-05-12 13:11:47', '2025-05-12 13:11:47'),
(119, 'محمد نوح', 'mohdalsenini@gmail.com', '39800918', NULL, '8279e31be8dc185ac03d2a8554acabe9fda8bf0b', NULL, NULL, NULL, NULL, '1', NULL, '2025-05-20 22:00:04', '2025-05-20 22:00:15'),
(120, 'Yousef Alaraideh', 'yoesef088@gmail.com', '37493099833', NULL, '9b3536f4166f1d995eebd0e60c9dafdf27310d6c', NULL, NULL, NULL, NULL, '1', NULL, '2025-05-22 22:05:19', '2025-05-22 22:09:23'),
(121, 'Hazem', 'zumaceaser@gmail.com', '01556860861', NULL, '17401dd4b90c208cdb5cf7c21cc22b19a0c40487', NULL, NULL, NULL, NULL, '1', NULL, '2025-05-24 19:50:40', '2025-05-24 19:51:07'),
(122, 'Forextolen', 'yazanjyazan503@gmail.com', '0793007988', NULL, 'c21722edb8dcda9082519ba756753b4eefe702cc', NULL, NULL, NULL, NULL, '1', NULL, '2025-05-30 20:02:39', '2025-05-30 20:02:50'),
(123, 'Mohammad', 'promise5000@outlook.com', '0797171503', NULL, 'c14ad04328f5da20c99939433a64e81f6c152891', NULL, NULL, NULL, NULL, '1', NULL, '2025-05-31 23:56:25', '2025-05-31 23:56:34'),
(124, 'علي', 'alomare.mafraq@gmail.com', '0790369541', NULL, '268b075fb202bbb15b268e771c61103b31d6ac25', NULL, NULL, NULL, NULL, '1', NULL, '2025-06-02 16:27:08', '2025-06-02 16:27:23'),
(125, 'احمد', 'dellpc859@gmail.com', '0796383578', NULL, 'de31548bcfa55f23fa47db725108ed9ddb3d8478', NULL, NULL, NULL, NULL, '1', NULL, '2025-06-09 20:32:04', '2025-06-09 20:32:37'),
(126, 'فتحي بدر احمد سيف القباطي', 'fathbadr70@gmail.com', '0772303210', NULL, '707e1e054912d8b10cd4787bbb2d871b69adfd1b', NULL, NULL, NULL, NULL, '1', NULL, '2025-06-28 16:37:33', '2025-06-28 16:39:06'),
(127, 'vdpzkgxdrd', 'nensdzvj@testform.xyz', '8125', NULL, 'adb43f2b063937ec8b1bb2ba33252e6b83e3c5ef', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-02 16:47:49', '2025-07-02 16:47:49'),
(128, 'ايثار علاء', 'etharalaa@gmail.com', '07710920272', NULL, '85ed15eab706be667fffc52f925bf36a9073a1ed', NULL, NULL, NULL, NULL, '1', NULL, '2025-07-09 21:19:40', '2025-07-09 21:19:58'),
(129, '‪Ahmed Nabil fawzy‬‏', 'info@falcon-cctv.com', '01022891264', NULL, 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', NULL, NULL, NULL, NULL, '1', NULL, '2025-07-16 20:10:11', '2025-07-16 20:10:24'),
(130, 'ppo', 'innovix.offical@gmail.com', '4543555', NULL, 'f953abd51c33d158f46e9034b1937b3c3890b0cc', NULL, NULL, NULL, NULL, '1', NULL, '2025-07-26 00:01:35', '2025-07-26 00:02:03'),
(131, 'mhdxjnfief', 'twveiujg@testform.xyz', '1367', NULL, 'a7cf3d352d52ca94362749625d0927f3156ada1b', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-27 13:30:24', '2025-07-27 13:30:24'),
(132, 'jannataldardissi', 'jannataldardissi@gmail.com', '0788856431', NULL, '65472eaf73857f6f93a9de6fb7d1ffb5013c2b71', NULL, NULL, NULL, NULL, '1', NULL, '2025-08-27 02:45:08', '2025-08-27 02:45:15'),
(133, 'omar', 'omar.zidane2005@hotmail.com', '9993294', NULL, 'df8d53e2025368d8c307bc3b660586ed28cc386b', NULL, NULL, NULL, NULL, '0', NULL, '2025-10-08 04:59:38', '2025-10-08 10:37:28'),
(134, 'QPlDSRbDK', 'uhiwifoyec574@gmail.com', '6153853087', NULL, '81f78c2405901773e0c05ed545ae2c1b867b699d', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-08 16:35:12', '2025-10-08 16:35:12'),
(135, 'ynsnDuyYcf', 'imazijaj686@gmail.com', '2537788408', NULL, 'cb02736ac3eab8cf7592666ae9ffde77bf7b442b', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-10 15:49:38', '2025-10-10 15:49:38'),
(136, 'UuTUvoKBI', 'anoyavize94@gmail.com', '8017431154', NULL, '9877625a6c5f1d519827fd9543fa0c15f73f5e52', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-10 18:50:42', '2025-10-10 18:50:42'),
(137, 'oDujAkDtIs', 'uhuhaday87@gmail.com', '5148904404', NULL, '6a930fa1a722e704cac81d67b61c6f3f3b1c5731', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-12 01:30:27', '2025-10-12 01:30:27'),
(138, 'flwoRdlLiS', 'gecuteca26@gmail.com', '3493707526', NULL, '2406f3144b4a895cd1e7868c83424b258cc85433', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-12 02:23:31', '2025-10-12 02:23:31'),
(139, 'bGGppXNh', 'lavukixolo03@gmail.com', '6088631036', NULL, 'a0014647f595a6c214bafc895d2d3e569d189b96', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-12 21:02:43', '2025-10-12 21:02:43'),
(140, 'WohVgndBgagBdAx', 'omecisolexi342@gmail.com', '4728501916', NULL, '9f047766bd4ad7d465a576956d83446a4ea7170a', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-13 11:37:57', '2025-10-13 11:37:57'),
(141, 'tuKpiiERhqovgCS', 'iqepoxejidek40@gmail.com', '8674575345', NULL, '1b0bba3c77964f7b55ee6fca37cf749ee1294aef', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-13 12:59:27', '2025-10-13 12:59:27'),
(142, 'bIQKpKkbxwyQ', 'uwecufivig680@gmail.com', '9962466505', NULL, '76683ec6db1181b9dd1b74e2b1d096d7c1586d8d', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:24:41', '2025-10-17 10:24:41'),
(143, 'erla', 'erlasigma71@gmail.com', '16142073008', NULL, '6f537e055ea3648341546ce44e064873827ccbdc', NULL, NULL, NULL, NULL, '0', NULL, '2025-10-20 04:55:20', '2025-10-20 04:58:55'),
(144, 'kvekxZtxpRrgRhtDPhTSDH', 'otekalulotu20@gmail.com', '9765149904', NULL, 'c5c8f9711db31fcf0ef9bdb36de4a0ed78d7c0e6', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-23 14:42:43', '2025-10-23 14:42:43'),
(145, 'MPWNnfigNGzZIULNxQB', 'pasisiv639@gmail.com', '3773152722', NULL, '34af56d202d42a413857e5466d624b18a74fbede', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-28 04:46:22', '2025-10-28 04:46:22'),
(146, 'ZUUResQVzbrrNnWCbokA', 'katayadennis118@gmail.com', '9393937466', NULL, '391a071dceeed94352140fb9b47961e6502c82e0', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-29 23:08:11', '2025-10-29 23:08:11'),
(147, 'Abeer', 'abeer2507x@gmail.com', '0967230391', NULL, 'a7932823ac634aaabc3674d38effac908e46c776', NULL, NULL, NULL, NULL, '1', NULL, '2025-10-30 23:43:46', '2025-10-30 23:43:50'),
(148, 'LzfsZPkFnEAGhhXvPc', 'yehedukulel70@gmail.com', '8888460249', NULL, 'b5cf028f3484957d546fe5cb327da4adc884e7b2', NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-03 03:11:11', '2025-11-03 03:11:11'),
(149, 'QMtxWqTzUWNTZhhj', 'axejazenoq57@gmail.com', '7601230361', NULL, '55a962cab4698633e1070e458595f321cad742eb', NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-14 12:06:14', '2025-11-14 12:06:14'),
(150, 'محمد صلاح منصور بشندي', 'mohamed.bashandy.bemo@gmail.com', '01207920109', NULL, '381664f19845e3d57c071007c0139a428bf459d4', 13, '34', NULL, NULL, '1', '1', NULL, NULL),
(151, 'Glitch', 'clachnight@gmail.com', '0000000000', NULL, 'c3e54c71bcf20dc12eb27c8c30daf413d60c8289', NULL, NULL, NULL, NULL, '1', '1', NULL, NULL),
(152, 'Mahmoud Mohamed', 'mahmudsaed997@gmail.com', '01113278937', NULL, 'c129b324aee662b04eccf68babba85851346dff9', NULL, NULL, NULL, NULL, '1', '1', NULL, NULL),
(153, 'Hatem Bushnaq', 'hatem2005bushnaq@gmail.com', '0000000000', NULL, 'bbd48d84f05f73e65a259c93e1e7e070200ce008', NULL, NULL, NULL, NULL, '1', '1', NULL, NULL),
(154, 'wolf station', 'wolfstation.store@gmail.com', '0000000000', NULL, '76177f84015502a31058afb25750cf3d424b10ba', NULL, NULL, NULL, NULL, '1', '1', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `verify`
--

DROP TABLE IF EXISTS `verify`;
CREATE TABLE `verify` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `verifiable_type` varchar(255) DEFAULT NULL,
  `verifiable_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `verify`
--

INSERT INTO `verify` (`id`, `code`, `email`, `created_at`, `updated_at`, `verifiable_type`, `verifiable_id`) VALUES
(4, '886969', 'mo@gmail.com', '2025-10-02 08:42:41', '2025-10-02 08:49:31', 'App\\Models\\Student', 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`addresse_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `babs`
--
ALTER TABLE `babs`
  ADD PRIMARY KEY (`bab_id`);

--
-- Indexes for table `bannars`
--
ALTER TABLE `bannars`
  ADD PRIMARY KEY (`Bannar_id`);

--
-- Indexes for table `blogseos`
--
ALTER TABLE `blogseos`
  ADD PRIMARY KEY (`blogseo_id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`brand_id`);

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
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_post_id_foreign` (`post_id`),
  ADD KEY `carts_options_hash_index` (`options_hash`);

--
-- Indexes for table `cart_cons`
--
ALTER TABLE `cart_cons`
  ADD PRIMARY KEY (`cart_con_id`);

--
-- Indexes for table `cats`
--
ALTER TABLE `cats`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`chat_id`);

--
-- Indexes for table `chat_cons`
--
ALTER TABLE `chat_cons`
  ADD PRIMARY KEY (`chat_con_id`);

--
-- Indexes for table `collections`
--
ALTER TABLE `collections`
  ADD PRIMARY KEY (`collection_id`);

--
-- Indexes for table `collection_cons`
--
ALTER TABLE `collection_cons`
  ADD PRIMARY KEY (`collectioncon_id`);

--
-- Indexes for table `coments`
--
ALTER TABLE `coments`
  ADD PRIMARY KEY (`coment_id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`coupon_id`);

--
-- Indexes for table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`currencie_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `homes`
--
ALTER TABLE `homes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `imgposts`
--
ALTER TABLE `imgposts`
  ADD PRIMARY KEY (`imgpost_id`);

--
-- Indexes for table `languages`
--
ALTER TABLE `languages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`like_id`),
  ADD UNIQUE KEY `unique_user_post_like` (`user_id`,`post_con_id`),
  ADD KEY `fk_likes_post` (`post_con_id`);

--
-- Indexes for table `massages`
--
ALTER TABLE `massages`
  ADD PRIMARY KEY (`massage_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offars`
--
ALTER TABLE `offars`
  ADD PRIMARY KEY (`offar_id`);

--
-- Indexes for table `offers_cons`
--
ALTER TABLE `offers_cons`
  ADD PRIMARY KEY (`offers_con`);

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`option_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`);

--
-- Indexes for table `order_cons`
--
ALTER TABLE `order_cons`
  ADD PRIMARY KEY (`order_con_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`plan_id`);

--
-- Indexes for table `points`
--
ALTER TABLE `points`
  ADD PRIMARY KEY (`point_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `fk_posts_bab` (`bab_id`);

--
-- Indexes for table `post_options`
--
ALTER TABLE `post_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_options_post_id` (`post_id`),
  ADD KEY `post_options_depends_on_option_id_index` (`depends_on_option_id`);

--
-- Indexes for table `post_options_input`
--
ALTER TABLE `post_options_input`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_option_id` (`post_option_id`);

--
-- Indexes for table `post_options_option`
--
ALTER TABLE `post_options_option`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_options_post_id_frk` (`post_option_id`);

--
-- Indexes for table `post_options_select`
--
ALTER TABLE `post_options_select`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_post_options_select_post_option` (`post_option_id`);

--
-- Indexes for table `prices`
--
ALTER TABLE `prices`
  ADD PRIMARY KEY (`price_id`),
  ADD UNIQUE KEY `new` (`price_id`),
  ADD KEY `fk_prices_currencies` (`currencie_id`);

--
-- Indexes for table `product_vitals`
--
ALTER TABLE `product_vitals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_vitals_post_id_foreign` (`post_id`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`promotion_id`);

--
-- Indexes for table `selects`
--
ALTER TABLE `selects`
  ADD PRIMARY KEY (`select_id`);

--
-- Indexes for table `sellers`
--
ALTER TABLE `sellers`
  ADD PRIMARY KEY (`seller_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_id`);

--
-- Indexes for table `shippings`
--
ALTER TABLE `shippings`
  ADD PRIMARY KEY (`shipping_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `verify`
--
ALTER TABLE `verify`
  ADD PRIMARY KEY (`id`),
  ADD KEY `verify_verifiable_type_verifiable_id_index` (`verifiable_type`,`verifiable_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `addresse_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `babs`
--
ALTER TABLE `babs`
  MODIFY `bab_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `bannars`
--
ALTER TABLE `bannars`
  MODIFY `Bannar_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `blogseos`
--
ALTER TABLE `blogseos`
  MODIFY `blogseo_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `brand_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `cart_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=628;

--
-- AUTO_INCREMENT for table `cart_cons`
--
ALTER TABLE `cart_cons`
  MODIFY `cart_con_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=591;

--
-- AUTO_INCREMENT for table `cats`
--
ALTER TABLE `cats`
  MODIFY `cat_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `chat_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `chat_cons`
--
ALTER TABLE `chat_cons`
  MODIFY `chat_con_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `collections`
--
ALTER TABLE `collections`
  MODIFY `collection_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `collection_cons`
--
ALTER TABLE `collection_cons`
  MODIFY `collectioncon_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=156;

--
-- AUTO_INCREMENT for table `coments`
--
ALTER TABLE `coments`
  MODIFY `coment_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `coupon_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `currencie_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `homes`
--
ALTER TABLE `homes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `imgposts`
--
ALTER TABLE `imgposts`
  MODIFY `imgpost_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `languages`
--
ALTER TABLE `languages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `like_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- AUTO_INCREMENT for table `massages`
--
ALTER TABLE `massages`
  MODIFY `massage_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=587;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `offars`
--
ALTER TABLE `offars`
  MODIFY `offar_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `offers_cons`
--
ALTER TABLE `offers_cons`
  MODIFY `offers_con` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `option_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=289;

--
-- AUTO_INCREMENT for table `order_cons`
--
ALTER TABLE `order_cons`
  MODIFY `order_con_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=144;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `plan_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `points`
--
ALTER TABLE `points`
  MODIFY `point_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=508;

--
-- AUTO_INCREMENT for table `post_options`
--
ALTER TABLE `post_options`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=175;

--
-- AUTO_INCREMENT for table `post_options_input`
--
ALTER TABLE `post_options_input`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `post_options_option`
--
ALTER TABLE `post_options_option`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT for table `post_options_select`
--
ALTER TABLE `post_options_select`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `prices`
--
ALTER TABLE `prices`
  MODIFY `price_id` int(50) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `product_vitals`
--
ALTER TABLE `product_vitals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `promotion_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `selects`
--
ALTER TABLE `selects`
  MODIFY `select_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sellers`
--
ALTER TABLE `sellers`
  MODIFY `seller_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `setting_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shippings`
--
ALTER TABLE `shippings`
  MODIFY `shipping_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=155;

--
-- AUTO_INCREMENT for table `verify`
--
ALTER TABLE `verify`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `fk_likes_post` FOREIGN KEY (`post_con_id`) REFERENCES `posts` (`post_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_likes_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `fk_posts_bab` FOREIGN KEY (`bab_id`) REFERENCES `babs` (`bab_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `post_options`
--
ALTER TABLE `post_options`
  ADD CONSTRAINT `post_options_post_id` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`);

--
-- Constraints for table `post_options_input`
--
ALTER TABLE `post_options_input`
  ADD CONSTRAINT `post_options_input_ibfk_1` FOREIGN KEY (`post_option_id`) REFERENCES `post_options` (`id`);

--
-- Constraints for table `post_options_option`
--
ALTER TABLE `post_options_option`
  ADD CONSTRAINT `post_options_post_id_frk` FOREIGN KEY (`post_option_id`) REFERENCES `post_options` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `post_options_select`
--
ALTER TABLE `post_options_select`
  ADD CONSTRAINT `fk_post_options_select_post_option` FOREIGN KEY (`post_option_id`) REFERENCES `post_options` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `prices`
--
ALTER TABLE `prices`
  ADD CONSTRAINT `fk_prices_currencies` FOREIGN KEY (`currencie_id`) REFERENCES `currencies` (`currencie_id`) ON UPDATE CASCADE;

--
-- Constraints for table `product_vitals`
--
ALTER TABLE `product_vitals`
  ADD CONSTRAINT `product_vitals_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
