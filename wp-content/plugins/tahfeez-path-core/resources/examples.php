<?php
/** Fictional practice records only. No real credentials, books or contact details. */
defined( 'ABSPATH' ) || exit;
$examples = array();
$directory = require __DIR__ . '/directory-examples.php';
foreach ( array(
	array( 'Arabic Reading Foundations', 'أساسيات القراءة العربية', 'Recognize letters and vowels. Read your first connected words.', 'تعرّف إلى الحروف والحركات واقرأ كلمات متصلة.', 'Arabic', 'Beginner', 'العربية · مبتدئ' ),
	array( 'Arabic Writing & Handwriting', 'الكتابة والخط العربي', 'Practise the shapes of each letter. Join letters and write short sentences.', 'تدرّب على أشكال الحروف ووصلها وكتابة جمل قصيرة.', 'Arabic', 'Beginner', 'العربية · مبتدئ' ),
	array( 'Quran Reading & Fluency', 'تلاوة القرآن بطلاقة', 'Read a passage at a steady pace. Pause at appropriate points.', 'اقرأ بوتيرة ثابتة وتدرّب على مواضع الوقف.', 'Quran', 'Intermediate', 'القرآن · متوسط' ),
	array( 'Practical Tajweed', 'التجويد العملي', 'Identify articulation points. Apply the rules of madd in recitation.', 'تعلّم مخارج الحروف وطبّق أحكام المد في التلاوة.', 'Tajweed', 'Intermediate', 'التجويد · متوسط' ),
	array( 'Quran Memorization', 'حفظ القرآن', 'Choose a daily portion. Schedule regular review with your teacher.', 'اختر وردًا يوميًا ونظّم المراجعة مع معلمك.', 'Hifz', 'All levels', 'الحفظ · جميع المستويات' ),
	array( 'Arabic & Islamic Foundations', 'اللغة العربية وأساسيات الإسلام', 'Build everyday vocabulary. Understand common expressions used in prayer.', 'اكتسب مفردات يومية وتعرّف إلى معاني عبارات الصلاة.', 'Arabic', 'Beginner', 'العربية · مبتدئ' ),
) as $index => [ $name, $ar, $body, $translation, $track, $level, $terms ] ) {
	$examples['tp_program'][] = array( $name, $body, $ar, $translation, array(
		'minutes' => array( 30, 45, 60 ), 'objectives' => str_replace( '. ', "\n", $body ),
		'ar_objectives' => $translation, 'ar_terms' => $terms,
	) + $directory['tp_program'][ $index ], array( 'tp_track' => array( $track ), 'tp_level' => array( $level ) ) );
}
foreach ( array(
	array( 'Maryam', 'مريم', 'Female', 'Maryam starts with the sounds your child knows and builds up to reading a short line aloud.', 'تبدأ مريم بالأصوات التي يعرفها طفلك، ثم تساعده على قراءة سطر قصير بصوت مسموع.' ),
	array( 'Yusuf', 'يوسف', 'Male', 'Yusuf listens as you recite, then models the sounds you find difficult so you can hear the difference.', 'يستمع يوسف إلى تلاوتك ثم ينطق الأصوات التي تصعب عليك لتسمع الفرق وتعيد المحاولة.' ),
	array( 'Khadijah', 'خديجة', 'Female', 'Khadijah shows you how Arabic letters change shape as you write your first words.', 'تريك خديجة كيف يتغير شكل الحرف عندما تكتبه في أول الكلمة ووسطها وآخرها.' ),
	array( 'Omar', 'عمر', 'Male', 'Omar helps you choose a daily portion that leaves enough time to revisit what you already know.', 'يساعدك عمر في اختيار ورد يومي يترك لك وقتًا كافيًا لمراجعة ما حفظته.' ),
	array( 'Hana', 'هناء', 'Female', 'Hana introduces a few Arabic words each lesson and helps you use them in a conversation.', 'تقدّم هناء بضع كلمات عربية في كل حصة وتساعدك على استخدامها في الحوار.' ),
	array( 'Bilal', 'بلال', 'Male', 'Bilal works with returning learners to find the passages that need attention and rebuild a review habit.', 'يساعد بلال العائدين إلى الحفظ على تحديد المواضع التي تحتاج إلى تثبيت والعودة إلى المراجعة المنتظمة.' ),
) as $index => [ $name, $ar, $gender, $bio, $bio_ar ] ) {
	$examples['tp_teacher'][] = array( $name, $bio, $ar, $bio_ar, array( 'gender' => $gender, 'ar_terms' => 'العربية والإنجليزية' ) + $directory['tp_teacher'][ $index ], array( 'tp_language' => array( 'Arabic', 'English' ) ) );
}
$examples['tp_faq'] = array(
	array( 'Do I need to know Arabic?', 'No. We can start with the alphabet and short vowels.', 'هل أحتاج إلى معرفة العربية؟', 'لا، يمكننا البدء بالحروف والحركات.' ),
	array( 'What happens during a trial?', 'You meet a teacher for 30 minutes to discuss your goals and agree on a starting point.', 'ماذا يحدث في الجلسة التجريبية؟', 'تلتقي بالمعلم لمدة ٣٠ دقيقة لمناقشة أهدافك وتحديد نقطة البداية.' ),
	array( 'Can I request a female teacher?', 'Yes. Select your preference when you book.', 'هل يمكن طلب معلمة؟', 'نعم، حدّد تفضيلك عند الحجز.' ),
	array( 'Are lessons private?', 'Yes. Each lesson is for one learner and one teacher.', 'هل الدروس فردية؟', 'نعم، كل درس لطالب واحد مع معلمه.' ),
	array( 'How long is a lesson?', 'Regular lessons can last 30, 45 or 60 minutes.', 'ما مدة الحصة؟', '٣٠ أو ٤٥ أو ٦٠ دقيقة.' ),
	array( 'Which time zone should I choose?', 'Select the city that follows your local clock. We confirm the time by email.', 'كيف أختار المنطقة الزمنية؟', 'اختر مدينة توافق توقيتك المحلي وسنؤكد الموعد بالبريد الإلكتروني.' ),
);
foreach ( array(
	array( 'Sarah H.', 'My son reads straight from the Mushaf and I can follow his progress.', 'سارة', 'يقرأ ابني من المصحف وأستطيع متابعة تقدمه.' ),
	array( 'Daniel M.', 'We started with the alphabet and worked up to short surahs.', 'دانيال', 'بدأنا بالحروف ثم انتقلنا إلى قصار السور.' ),
	array( 'Nadia A.', 'A clear revision plan helped me practise on busy days.', 'نادية', 'خطة المراجعة ساعدتني في الأيام المزدحمة.' ),
	array( 'Omar T.', 'I finish each lesson knowing what to practise next.', 'عمر', 'أنهي كل درس وأنا أعرف ما سأراجعه.' ),
) as $entry ) {
	$entry[] = array( 'byline' => 'Sample review', 'ar_byline' => 'شهادة توضيحية' );
	$examples['tp_testimonial'][] = $entry;
}
foreach ( array(
	'Arabic Reading Books' => array( 'First letters', 'Reading connected words' ),
	'Arabic Writing Books' => array( 'Letter tracing', 'Short dictation' ),
	'Supplementary Resources' => array( 'Tajweed exercises', 'Revision journal' ),
) as $category => $books ) {
	foreach ( $books as $book ) {
		$examples['tp_book'][] = array( $book, 'Example catalog entry. No PDF is attached.', $book, 'كتاب تجريبي بلا ملف مرفق.', array(), array( 'tp_book_category' => array( $category ) ) );
	}
}
return $examples;
