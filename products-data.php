<?php
/**
 * Macvel products. Used by products.php, product-template.php, the home page
 * and seo.php.
 *
 * To add a product:
 *   1. Add an entry below (the key is the product's page file name).
 *   2. Copy any product page file (e.g. devi-women-safety-app.php) to the new file name.
 *   3. Put a 400x400 image in assets/images/products/.
 *   4. Add the page to sitemap.xml.
 */

$PRODUCTS = [
    'devi-women-safety-app.php' => [
        'name'        => 'DEVI',
        'name_ta'     => 'தேவி',
        'heading'     => 'DEVI – Women Safety SOS App',
        'category'    => 'Women Safety App',
        'tagline'     => 'Help is one press away',
        'image'       => 'assets/images/products/devi.jpg',
        'banner'      => 'assets/images/products/devi-feature.jpg',
        'short'       => 'Women safety SOS app. One press sends your live location to your guardians by WhatsApp and calls them automatically.',
        'about'       => 'DEVI is a women safety app built by Macvel Software Solutions. When you press SOS, DEVI sends your live location to up to three guardians you choose, by WhatsApp message and by an automated phone call. Instant SOS works even without creating an account, so help is always one press away.',
        'features'    => [
            ['One-press SOS', 'A single press sends an emergency alert. No typing, no searching for contacts.'],
            ['WhatsApp location alert', 'Your guardians get a WhatsApp message with a link to where the SOS was pressed.'],
            ['Automatic phone call', 'DEVI calls your guardians as well, so the alert is noticed even if they miss the message.'],
            ['Up to 3 guardians', 'Choose the family members or friends who should be alerted.'],
            ['Instant SOS without an account', 'Anyone can send an SOS straight away, even before signing up.'],
            ['Private and secure', 'Sign in with your mobile number and a WhatsApp code. Personal data is stored encrypted.'],
        ],
        'platforms'   => ['Android'],
        'os'          => 'Android',
        'app_category'=> 'LifestyleApplication',
        'links'       => [
            ['Get it on Google Play', 'https://play.google.com/store/apps/details?id=com.macvelsoftware.devi', 'fab fa-google-play'],
        ],
        'seo_title'   => 'DEVI Women Safety App | SOS Alert to WhatsApp & Phone | Macvel',
        'seo_desc'    => 'DEVI is a women safety SOS app for India. One press sends your live location to up to 3 guardians by WhatsApp and an automatic phone call. Available on Google Play.',
    ],

    'eluthukal-tamil-learning-app.php' => [
        'name'        => 'Eluthukal',
        'name_ta'     => 'எழுத்துக்கள்',
        'heading'     => 'Eluthukal (எழுத்துக்கள்) – Tamil Alphabet Learning App for Kids',
        'store_name'  => 'DEVI TAMIL',
        'category'    => 'Tamil Learning App',
        'tagline'     => 'Learn Tamil letters the fun way',
        'image'       => 'assets/images/products/eluthukal.jpg',
        'short'       => 'Tamil alphabet learning app for children: letters, handwriting practice with AI feedback, stories, rhymes and quizzes.',
        'about'       => 'Eluthukal (எழுத்துக்கள்), available on Google Play as DEVI TAMIL, makes learning the Tamil language interactive and fun for children and beginners. Kids learn உயிர், மெய், உயிர்மெய் and ஆய்த எழுத்து with pronunciation and stroke guides, practise writing on screen with AI handwriting recognition, and enjoy Tamil moral stories (நீதிக்கதைகள்) and rhymes with audio.',
        'features'    => [
            ['All Tamil letters', 'உயிர் (vowels), மெய் (consonants), உயிர்மெய் (compound letters) and ஆய்த எழுத்து with correct pronunciation.'],
            ['AI handwriting check', 'Children write letters on the screen and an on-device AI model checks them instantly.'],
            ['Stories and rhymes', 'Tamil moral stories and rhymes with audio narration.'],
            ['Quizzes and badges', 'Letter matching and spelling games with stars and rewards that keep kids motivated.'],
            ['Progress tracking', 'Parents and teachers can see how each child is progressing.'],
            ['Admin dashboard', 'Lessons, audio and content are managed from a web admin panel.'],
        ],
        'platforms'   => ['Android', 'iOS'],
        'os'          => 'Android, iOS',
        'app_category'=> 'EducationalApplication',
        'links'       => [
            ['Get it on Google Play', 'https://play.google.com/store/apps/details?id=com.macvel.eluthukal', 'fab fa-google-play'],
        ],
        'seo_title'   => 'Eluthukal (எழுத்துக்கள்) – DEVI TAMIL Learning App for Kids | Macvel',
        'seo_desc'    => 'Eluthukal (எழுத்துக்கள்), DEVI TAMIL on Google Play: Tamil alphabet learning app for kids with uyir, mei and uyirmei letters, AI handwriting practice, stories and quizzes.',
    ],

    'alphabets-english-learning-app.php' => [
        'name'        => 'Alphabets',
        'name_ta'     => '',
        'heading'     => 'Alphabets – English ABC Learning App for Kids',
        'category'    => 'English Learning App',
        'tagline'     => 'Learn the 26 letters, A to Z',
        'image'       => 'assets/images/products/alphabets.jpg',
        'short'       => 'English ABC learning app for kids: learn, read and write all 26 letters with videos, games and quizzes.',
        'about'       => 'Alphabets helps young children learn the 26 English letters from A to Z. Kids see and hear each letter, practise writing it, read simple words, watch learning videos and play games and quizzes that make the alphabet stick.',
        'features'    => [
            ['A to Z letter lessons', 'Every English letter with sound, picture and example words.'],
            ['Writing practice', 'Kids trace and write each letter on screen.'],
            ['Reading', 'Simple words and reading activities built on the letters learnt.'],
            ['Learning videos', 'Short videos that teach letters and phonics.'],
            ['Games and quizzes', 'Fun games and quizzes to test and reward what children learn.'],
            ['Admin panel', 'Content and learners are managed from a web admin panel.'],
        ],
        'platforms'   => ['Android', 'iOS'],
        'os'          => 'Android, iOS',
        'app_category'=> 'EducationalApplication',
        'links'       => [],
        'seo_title'   => 'Alphabets – English ABC Learning App for Kids | Macvel',
        'seo_desc'    => 'Alphabets: English ABC learning app for kids. Learn, read and write the 26 letters A to Z with videos, writing practice, games and quizzes.',
    ],

    'azhagu-tamil-yappu-app.php' => [
        'name'        => 'Azhagu Tamil Yappu',
        'name_ta'     => 'அழகுத் தமிழ் யாப்பு',
        'heading'     => 'Azhagu Tamil Yappu (அழகுத் தமிழ் யாப்பு) – Tamil Grammar Learning App',
        'category'    => 'Tamil Grammar Learning App',
        'tagline'     => 'Learn யாப்பிலக்கணம் step by step',
        'image'       => 'assets/images/products/azhagu-tamil-yappu.jpg',
        'short'       => 'Tamil yappilakkanam (யாப்பிலக்கணம்) learning app for school students with lessons, practice, games and assessments.',
        'about'       => 'Azhagu Tamil Yappu (அழகுத் தமிழ் யாப்பு) helps school students learn Tamil prosody, யாப்பிலக்கணம், in a simple and engaging way. Students follow lessons, practise with flashcards and activities, play games such as the அசை speed challenge, take assessments and track their progress, while schools manage students and announcements from an admin portal.',
        'features'    => [
            ['Structured lessons', 'யாப்பு explained step by step, from the basics to full verse analysis.'],
            ['Practice and flashcards', 'Yappu flashcards and practice activities after every lesson.'],
            ['Learning games', 'Games such as the அசை speed challenge make grammar fun.'],
            ['Assessments', 'Tests that check understanding and show where students need help.'],
            ['Progress reports', 'Skill mastery and progress reports for each student.'],
            ['School admin portal', 'Schools manage students, content and announcements.'],
        ],
        'platforms'   => ['Android', 'Web'],
        'os'          => 'Android, Web',
        'app_category'=> 'EducationalApplication',
        'links'       => [],
        'seo_title'   => 'Azhagu Tamil Yappu (அழகுத் தமிழ் யாப்பு) – Tamil Grammar App | Macvel',
        'seo_desc'    => 'Azhagu Tamil Yappu: Tamil yappilakkanam (யாப்பிலக்கணம்) learning app for students, with lessons, flashcards, games, assessments and progress reports.',
    ],

    'langnest-language-learning-app.php' => [
        'name'        => 'LangNest',
        'name_ta'     => '',
        'heading'     => 'LangNest – Language Learning App',
        'category'    => 'Language Learning App',
        'tagline'     => 'Learn languages through play',
        'image'       => 'assets/images/products/langnest.jpg',
        'short'       => 'Language learning app with chapters, practice, word games, assessments and progress tracking.',
        'about'       => 'LangNest is a language learning app for students. Learners work through chapters, practise with activities, and build vocabulary through word games such as flashcards, crosswords, fill-in-the-blanks and balloon pop. Assessments, daily reminders and progress tracking keep learners on course.',
        'features'    => [
            ['Chapter-based lessons', 'Clear chapters that take learners from basics to confident use.'],
            ['Practice activities', 'Exercises after every chapter to reinforce learning.'],
            ['Word games', 'Flashcards, crosswords, fill in the blanks, balloon pop and more.'],
            ['Assessments', 'Tests with history so learners can see their improvement.'],
            ['Daily reminders', 'Reminders that help learners build a daily habit.'],
            ['Progress tracking', 'Learning progress for every learner in one place.'],
        ],
        'platforms'   => ['Android', 'iOS', 'Web'],
        'os'          => 'Android, iOS, Web',
        'app_category'=> 'EducationalApplication',
        'links'       => [],
        'seo_title'   => 'LangNest – Language Learning App with Games | Macvel',
        'seo_desc'    => 'LangNest: language learning app with chapter lessons, practice, word games like crosswords and flashcards, assessments and progress tracking.',
    ],
];
