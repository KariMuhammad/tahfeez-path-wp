<?php
/** Fictional bilingual examples for the directory editors. */
defined( 'ABSPATH' ) || exit;

$programs = array(
	array(
		'illustration' => 'noorani-qaida', 'art_tone' => 'teal', 'art_en' => 'Reading', 'art_ar' => 'القراءة',
		'badges' => array(
			array( 'tone' => 'gold', 'en' => 'First steps', 'ar' => 'البداية' ),
			array( 'tone' => 'teal', 'en' => 'Arabic letters', 'ar' => 'الحروف' ),
		),
		'notice_icon' => 'book', 'notice' => 'Start from zero', 'ar_notice' => 'من البداية',
		'button_text' => 'Explore reading', 'ar_button_text' => 'اكتشف القراءة',
		'button_caption' => 'For readers learning their first letters.', 'ar_button_caption' => 'لمن يتعرّف إلى الحروف لأول مرة.',
		'highlights' => array(
			array( 'en' => 'Hear the difference between similar sounds', 'ar' => 'ميّز بين أصوات الحروف المتقاربة' ),
			array( 'en' => 'Blend letters with short vowels', 'ar' => 'اجمع الحروف مع الحركات القصيرة' ),
			array( 'en' => 'Read a line without transliteration', 'ar' => 'اقرأ سطرًا دون كتابة صوتية' ),
		),
	),
	array(
		'illustration' => 'plan', 'art_tone' => 'gold', 'art_en' => 'Writing', 'art_ar' => 'الخط',
		'badges' => array(
			array( 'tone' => 'gold', 'en' => 'Beginner', 'ar' => 'مبتدئ' ),
			array( 'tone' => 'teal', 'en' => 'Letter forms', 'ar' => 'أشكال الحروف' ),
		),
		'notice_icon' => 'star', 'notice' => 'Pen and paper', 'ar_notice' => 'قلم وورقة',
		'button_text' => 'See writing lessons', 'ar_button_text' => 'دروس الكتابة',
		'button_caption' => 'Bring a notebook to your first lesson.', 'ar_button_caption' => 'أحضر دفترًا للحصة الأولى.',
		'highlights' => array(
			array( 'en' => 'Trace each stroke with your teacher', 'ar' => 'تتبّع كل خط مع معلّمك' ),
			array( 'en' => 'Practise initial, middle and final forms', 'ar' => 'تدرّب على أشكال الحرف في الكلمة' ),
			array( 'en' => 'Write a sentence from dictation', 'ar' => 'اكتب جملة من الإملاء' ),
		),
	),
	array(
		'illustration' => 'recite', 'art_tone' => 'mint', 'art_en' => 'Fluency', 'art_ar' => 'التلاوة',
		'badges' => array(
			array( 'tone' => 'gold', 'en' => 'Intermediate', 'ar' => 'متوسط' ),
			array( 'tone' => 'teal', 'en' => 'Recitation', 'ar' => 'تلاوة' ),
		),
		'notice_icon' => 'clock', 'notice' => 'Live feedback', 'ar_notice' => 'تصحيح مباشر',
		'button_text' => 'Explore recitation', 'ar_button_text' => 'دروس التلاوة',
		'button_caption' => 'For learners who can already read Arabic.', 'ar_button_caption' => 'لمن يستطيع قراءة العربية.',
		'highlights' => array(
			array( 'en' => 'Read aloud alongside a model recitation', 'ar' => 'اقرأ بصوت مسموع مع تلاوة نموذجية' ),
			array( 'en' => 'Mark natural pauses in the ayah', 'ar' => 'حدّد مواضع الوقف في الآية' ),
			array( 'en' => 'Repeat difficult passages at your own pace', 'ar' => 'كرّر المقاطع الصعبة على مهل' ),
		),
	),
	array(
		'illustration' => 'tajweed', 'art_tone' => 'blue', 'art_en' => 'Tajweed', 'art_ar' => 'التجويد',
		'badges' => array(
			array( 'tone' => 'gold', 'en' => 'Intermediate', 'ar' => 'متوسط' ),
			array( 'tone' => 'teal', 'en' => 'Pronunciation', 'ar' => 'النطق' ),
		),
		'notice_icon' => 'globe', 'notice' => 'Arabic or English', 'ar_notice' => 'بالعربية أو الإنجليزية',
		'button_text' => 'Study Tajweed', 'ar_button_text' => 'تعلّم التجويد',
		'button_caption' => 'Practise one rule at a time.', 'ar_button_caption' => 'تدرّب على حكم واحد في كل مرة.',
		'highlights' => array(
			array( 'en' => 'Compare the sounds of ق and ك', 'ar' => 'قارن بين صوتي القاف والكاف' ),
			array( 'en' => 'Count the beats of each madd', 'ar' => 'عدّ حركات كل مدّ' ),
			array( 'en' => 'Apply ghunnah in short surahs', 'ar' => 'طبّق الغنّة في السور القصيرة' ),
		),
	),
	array(
		'illustration' => 'hifz-plan', 'art_tone' => 'teal', 'art_en' => 'Hifz', 'art_ar' => 'الحفظ', 'featured' => '1',
		'badges' => array(
			array( 'tone' => 'gold', 'en' => 'All levels', 'ar' => 'كل المستويات' ),
			array( 'tone' => 'teal', 'en' => 'Memorization', 'ar' => 'حفظ القرآن' ),
		),
		'notice_icon' => 'book', 'notice' => 'Review every lesson', 'ar_notice' => 'مراجعة في كل حصة',
		'button_text' => 'Explore the Hifz path', 'ar_button_text' => 'اكتشف مسار الحفظ',
		'button_caption' => 'Begin with a short surah or continue your current Juz.', 'ar_button_caption' => 'ابدأ بسورة قصيرة أو تابع الجزء الذي تحفظه.',
		'highlights' => array(
			array( 'en' => 'Set a realistic number of ayat for each day', 'ar' => 'حدّد عدد الآيات المناسب لك كل يوم' ),
			array( 'en' => 'Recite from memory with immediate correction', 'ar' => 'سمّع ما حفظته مع التصحيح المباشر' ),
			array( 'en' => 'Keep earlier surahs fresh with weekly review', 'ar' => 'ثبّت السور السابقة بمراجعة أسبوعية' ),
		),
	),
	array(
		'illustration' => 'ijazah', 'art_tone' => 'gold', 'art_en' => 'Foundations', 'art_ar' => 'الأساسيات',
		'badges' => array(
			array( 'tone' => 'gold', 'en' => 'Beginner', 'ar' => 'مبتدئ' ),
			array( 'tone' => 'teal', 'en' => 'Vocabulary', 'ar' => 'مفردات' ),
		),
		'notice_icon' => 'user', 'notice' => 'For families', 'ar_notice' => 'للعائلات',
		'button_text' => 'Explore foundations', 'ar_button_text' => 'اكتشف الأساسيات',
		'button_caption' => 'Connect Arabic words with everyday worship.', 'ar_button_caption' => 'اربط كلمات العربية بعباداتك اليومية.',
		'highlights' => array(
			array( 'en' => 'Learn the meaning of Al-Fatihah', 'ar' => 'تعلّم معاني سورة الفاتحة' ),
			array( 'en' => 'Use new words in short conversations', 'ar' => 'استخدم كلمات جديدة في حوارات قصيرة' ),
			array( 'en' => 'Understand the duas you say each day', 'ar' => 'افهم الأدعية التي تردّدها كل يوم' ),
		),
	),
);
$teachers = array(
	array(
		array( 'icon' => 'book', 'en' => 'Letter sounds for first-time readers', 'ar' => 'أصوات الحروف للمبتدئين' ),
		array( 'icon' => 'user', 'en' => 'Short reading games for children', 'ar' => 'ألعاب قراءة قصيرة للصغار' ),
		array( 'icon' => 'star', 'en' => 'A new word to practise after each lesson', 'ar' => 'كلمة جديدة للتدرّب بعد كل حصة' ),
	),
	array(
		array( 'icon' => 'globe', 'en' => 'Tajweed explained in English or Arabic', 'ar' => 'شرح التجويد بالعربية أو الإنجليزية' ),
		array( 'icon' => 'award', 'en' => 'Close attention to articulation points', 'ar' => 'عناية دقيقة بمخارج الحروف' ),
		array( 'icon' => 'book', 'en' => 'Guided recitation of short surahs', 'ar' => 'تلاوة موجّهة للسور القصيرة' ),
	),
	array(
		array( 'icon' => 'star', 'en' => 'Step-by-step handwriting demonstrations', 'ar' => 'عرض خطوات الكتابة بالتفصيل' ),
		array( 'icon' => 'book', 'en' => 'Joining letters in everyday words', 'ar' => 'وصل الحروف في الكلمات اليومية' ),
		array( 'icon' => 'check', 'en' => 'Individual feedback on written work', 'ar' => 'تصحيح فردي للكتابة' ),
	),
	array(
		array( 'icon' => 'book', 'en' => 'Daily Hifz portions suited to your pace', 'ar' => 'ورد حفظ يومي يناسب سرعتك' ),
		array( 'icon' => 'clock', 'en' => 'A weekly revision timetable', 'ar' => 'جدول مراجعة أسبوعي' ),
		array( 'icon' => 'check', 'en' => 'Practice linking consecutive ayat', 'ar' => 'تدريب على ربط الآيات المتتالية' ),
	),
	array(
		array( 'icon' => 'globe', 'en' => 'Arabic conversation for beginners', 'ar' => 'محادثة عربية للمبتدئين' ),
		array( 'icon' => 'book', 'en' => 'Vocabulary from prayer and short surahs', 'ar' => 'مفردات من الصلاة وقصار السور' ),
		array( 'icon' => 'user', 'en' => 'Role play for everyday situations', 'ar' => 'تمثيل مواقف الحياة اليومية' ),
	),
	array(
		array( 'icon' => 'clock', 'en' => 'Flexible review for returning learners', 'ar' => 'مراجعة مرنة للعائدين إلى الحفظ' ),
		array( 'icon' => 'star', 'en' => 'Practice distinguishing similar ayat', 'ar' => 'تدريب على تمييز الآيات المتشابهة' ),
		array( 'icon' => 'check', 'en' => 'A record of passages to revisit', 'ar' => 'سجل بالمقاطع التي تحتاج إلى مراجعة' ),
	),
);
return array( 'tp_program' => $programs, 'tp_teacher' => array_map( static fn( $pros ) => array( 'pros' => $pros ), $teachers ) );
