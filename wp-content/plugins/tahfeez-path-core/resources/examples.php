<?php
/** Fictional practice records only. No real credentials, books or contact details. */
defined( 'ABSPATH' ) || exit;
$examples = array();
foreach ( array(
	array( 'Arabic Reading Foundations', 'أساسيات القراءة العربية', 'Recognize letters and vowels. Read your first connected words.', 'تعرّف إلى الحروف والحركات واقرأ كلمات متصلة.', 'Arabic', 'Beginner', 'العربية · مبتدئ' ),
	array( 'Arabic Writing & Handwriting', 'الكتابة والخط العربي', 'Practise the shapes of each letter. Join letters and write short sentences.', 'تدرّب على أشكال الحروف ووصلها وكتابة جمل قصيرة.', 'Arabic', 'Beginner', 'العربية · مبتدئ' ),
	array( 'Quran Reading & Fluency', 'تلاوة القرآن بطلاقة', 'Read a passage at a steady pace. Pause at appropriate points.', 'اقرأ بوتيرة ثابتة وتدرّب على مواضع الوقف.', 'Quran', 'Intermediate', 'القرآن · متوسط' ),
	array( 'Practical Tajweed', 'التجويد العملي', 'Identify articulation points. Apply the rules of madd in recitation.', 'تعلّم مخارج الحروف وطبّق أحكام المد في التلاوة.', 'Tajweed', 'Intermediate', 'التجويد · متوسط' ),
	array( 'Quran Memorization', 'حفظ القرآن', 'Choose a daily portion. Schedule regular review with your teacher.', 'اختر وردًا يوميًا ونظّم المراجعة مع معلمك.', 'Hifz', 'All levels', 'الحفظ · جميع المستويات' ),
	array( 'Arabic & Islamic Foundations', 'اللغة العربية وأساسيات الإسلام', 'Build everyday vocabulary. Understand common expressions used in prayer.', 'اكتسب مفردات يومية وتعرّف إلى معاني عبارات الصلاة.', 'Arabic', 'Beginner', 'العربية · مبتدئ' ),
) as [ $name, $ar, $body, $translation, $track, $level, $terms ] ) {
	$examples['tp_program'][] = array( $name, $body, $ar, $translation, array(
		'minutes' => array( 30, 45, 60 ), 'objectives' => str_replace( '. ', "\n", $body ),
		'ar_objectives' => $translation, 'ar_terms' => $terms,
	), array( 'tp_track' => array( $track ), 'tp_level' => array( $level ) ) );
}
foreach ( array(
	array( 'Maryam', 'مريم', 'Female', 'Reading', 'القراءة' ),
	array( 'Yusuf', 'يوسف', 'Male', 'Tajweed', 'التجويد' ),
	array( 'Khadijah', 'خديجة', 'Female', 'Writing', 'الكتابة' ),
	array( 'Omar', 'عمر', 'Male', 'Hifz', 'الحفظ' ),
	array( 'Hana', 'هناء', 'Female', 'Arabic', 'اللغة العربية' ),
	array( 'Bilal', 'بلال', 'Male', 'Revision', 'المراجعة' ),
) as [ $name, $ar, $gender, $subject, $subject_ar ] ) {
	$examples['tp_teacher'][] = array( $name, "$subject lessons with guided practice and individual feedback.", $ar, "دروس $subject_ar مع تدريب عملي وملاحظات فردية.", array( 'gender' => $gender, 'ar_terms' => 'العربية والإنجليزية' ), array( 'tp_language' => array( 'Arabic', 'English' ) ) );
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
