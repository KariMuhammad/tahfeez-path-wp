# Editing Tahfeez Path in WordPress

Sign in at [WordPress administration](http://localhost:8080/wp-admin/). The links here open the local development site. On another installation, use the same menus in WordPress.

## Build a page visually

1. Open [Pages → Add Page](http://localhost:8080/wp-admin/post-new.php?post_type=page). Give it a short, meaningful title. It becomes the public H1. Leave **Academy page → Display as** on **Standard page**. Changing a role can replace an existing academy page.
2. Keep the default template for normal navigation. For a focused page, use **Page → Template → Campaign · حملة**. The compact header links to booking and the footer contains the three policy links. The campaign template omits the homepage movie, preloader and scroll sequence.
3. Click **+** and select **Tahfeez Path**, or search for **Simple hero**. Hover to preview. For a complete starting page, open **Patterns → Tahfeez Path** and choose **Placement campaign** or **Academy overview**. **Admissions** and **Meet your teacher** are shorter combinations.
4. Click a section, then open the **Block** sidebar. Fill in the English and Arabic fields. Leave a field empty for its default when one exists. Choose **Select Image** or **Replace Image** and add meaningful alt text to informative photos in the Media Library. The cinematic hero uses a still image with a tinted overlay.
5. Open **Document Overview → List View**. Drag a row, or focus its **Move up** or **Move down** button and press Enter. Use the three-dot menu to duplicate or remove it. These changes affect page content only. Save a draft, reopen it and check the order.
6. For an in-page booking link, add a native Heading above **Trial form**. Under **Advanced → HTML anchor**, enter `apply` once. Put `#apply` in the hero URL for each language. Assign a different anchor if you copy that native heading. The trial form itself needs no custom ID.
7. Choose **Tone** for emerald, cream or gold. **Motion** gives a short entrance by default, a gentler fade on Reduced or no effect on Off. Device motion preferences take priority. For a static campaign choose Off on all sections.
8. Check **Preview → View in new tab** before publishing. Preview links and forms inside the editor are inactive. The public trial form sends applicants to the existing booking page for results and corrections.

### Choose where to edit

| Section | How to change it |
| --- | --- |
| Simple hero, cinematic hero, text with image | Set heading, body, picture, button and link in the Block sidebar. |
| Quick access, learning steps, statistics | Use **Add Item** and the arrows. Empty lists show defaults. Cards can have their own images and links. Default statistics follow the homepage figures. Replace or remove all sample claims before launch. |
| Programs and Teachers | Select published records or leave the list unchecked for all. Choose menu order, title or the order you checked them. Compact hides images and summaries. Edit the original record to change every placement. |
| FAQ and Testimonials | Manage entries under Tahfeez Path. Publish only approved copy. |
| Pricing and Our guarantee | Edit shared wording in academy Settings. The block heading and introduction are local. |
| WhatsApp and Book a free trial | Keep the default contact or booking destination, or enter a link for each language. |
| Trial form | Optionally select a default program. A valid program link takes priority. Check allowed durations, consent and time zone. |
| Golden divider | Select a tone to separate sections. |

To use a message in several places, select its blocks and choose **⋮ → Create pattern**, give it a name and enable **Synced**. Insert it from **My patterns** on another page. Check all placements before saving a shared edit. To change just one placement, use **Detach** first. Supplied starting layouts insert independent copies. Detaching a pattern keeps its live program, pricing and guarantee sources.

Change site colors under **Appearance → Customize → Homepage → Colors and layout**. The block palette follows these choices. The native Group block also offers emerald, cream and gold styles. For native text blocks use the typography and spacing presets. Check contrast after any palette change.

### Preview both languages and publish

- **EN / AR** in a section toolbar previews all branded sections. It does not translate native headings, change the page language or create a second URL.
- Create one page per language with its own title, slug, native text and search description. For Arabic, check **Academy page → Arabic (RTL)**. Reuse the same bilingual pattern if useful. Review both sets of labels and links.
- Use the editor device menu for desktop, tablet and mobile. Check long headings, image crops, card wrapping and how the form reads from top to bottom. Open each public preview and use Tab and Enter to check links, visible focus and the form. Test real submissions only in the local mail sandbox.
- Under **Academy page** set **Search description**. Enable **No indexing** to exclude a page from the sitemap and request no indexing. This does not make the page private. Keep confidential material off public pages.
- Once both pages are published, select each one under **Other language** on its counterpart, then save both. Confirm the language link works in both directions. Search alternates require both pages to be indexable. Local WordPress also discourages indexing site-wide.
- Keep campaign URLs free of names, addresses, phone numbers and student details. No advertising pixels or accounts are active.

## Change the homepage

1. Open the homepage while signed in as an administrator and select **Edit homepage design** in the top toolbar. You can also use [Appearance → Customize → Tahfeez Path · Homepage](http://localhost:8080/wp-admin/customize.php?autofocus%5Bpanel%5D=tp_home).
2. Click the blue **Edit** shortcut in the preview for a section. These shortcuts appear only inside the Customizer. Type in the **EN** or **AR** fields. Use the language switch in the preview to check the other language.
3. Check the phone preview, then select **Publish**. Clearing an override restores the supplied wording. Closing without publishing leaves the public version unchanged.

| What you want to change | Where to edit |
| --- | --- |
| Academy name, tagline, utility message, footer labels and credit | Homepage → Brand. The default English name follows the WordPress site title. |
| Site logo or browser icon | Appearance → Customize → Site Identity |
| Main heading, introduction, level labels and buttons | Homepage → Hero. The four levels keep their original booking codes. |
| Card titles, descriptions and destinations | Homepage → Quick Access and Quick access destinations. Use a full URL for each language. |
| Hero video, desktop and mobile posters, Learn layers, traveler, icons and final image | Homepage → Art and video. Select from Media Library. Keep the original crop and transparency for layered art. |
| Secondary hero and Learn links | Use the destination fields in Hero or Learn. Clear a link to restore the booking dialog. |
| Milestone labels, values and suffixes | Homepage → Milestones. Both languages share the numbers. Check the figures before replacing the sample label. |
| Colors and section visibility | Homepage → Colors and layout. Toggle **Programs**, **Onboarding**, **Teachers**, **Grow**, **Milestones**, **Testimonials**, **Articles**, **Pricing**, **Placement**, **FAQ** and **Final CTA** independently. **Articles** also only appear when published posts exist for the active language. Check contrast after color changes. |
| Extra content below the designed sections | Pages → Home or الرئيسية. Add standard WordPress blocks. |

The animation sequence and fixed section order (Hero, Quick Access, Learn, Programs, Memorize, Onboarding, Teachers, Grow, Milestones, Testimonials, Articles, Pricing, Placement, FAQ and Final CTA) are part of the PHP theme. The Customizer preserves that sequence while you edit. To remove the supplied sample reviews entirely, hide Testimonials until you have approved reviews. Removing every published testimonial restores the theme examples.

## Manage public pages and records

- [Tahfeez Path → Setup and examples](http://localhost:8080/wp-admin/admin.php?page=tp-demo) has English and Arabic edit links. On a fresh installation, **Create pages and menus only** adds the page structure without fictional listings. **Populate demo academy** also creates examples for local testing. It publishes the sample listings. Use the checkboxes to move individual examples to Trash. Reruns keep previous edits and leave trashed records alone.
- Use **Pages** to edit each language separately. To replace a page, choose its role and language in **Academy page**. Keep the Arabic homepage as the parent of Arabic pages. Set the English front page under **Settings → Reading**. Use the generated privacy link, since WordPress may reserve the plain slug for its default draft.
- Use **Appearance → Menus** to set **Homepage navigation**, **Inner page navigation**, **Footer navigation** and **Footer tracks and policies** in each language. By default, when the homepage menu is empty, or on inner pages when the inner menu is empty or unchanged from the seeded 6-item inner menu, the header shows the built-in bilingual menu with **Programs** and **Resources** submenus (including **Blog** and **Reviews**). Assigning a custom homepage menu or editing the inner menu switches the header to your custom items (two levels supported). In the footer, **Footer tracks and policies** routes matching policy and resource links into their columns.
- In **Tahfeez Path → Programs**, enter the English title and body, Arabic fields, tracks, levels, objectives and lesson lengths. One program ID serves both languages. Selecting no duration offers all three.
- In **Teachers**, enter the biography, featured image, languages, gender and verified credentials. Select an audio or video introduction from the Media Library or enter a public URL. Choose **Use URL instead** to clear the attachment. Upload approved clips of up to 60 seconds. Staff review credentials and clip length. Public profiles grant no login access.
- In **FAQs** and **Testimonials**, enter both language versions. Use **Order** to sort records. Publish new real records separately from examples. Replace the sample headings only after reviewing the records in both languages.
- **Reviews** has built-in routes at `/en/reviews/` and `/ar/reviews/` (no WordPress page needed), linked from **Resources → Reviews** and the footer. It lists published **Testimonials** with non-demo reviews first and marks seeded demo entries with a **Demo** badge.
- For bilingual blog posts, open **Academy blog language** in the post sidebar and set **Language / اللغة** to **Unassigned (normal WordPress post)**, **English (EN)** or **Arabic (AR · RTL)**. Unassigned posts stay out of `/en/blog/`, `/ar/blog/` and the homepage **Articles** section. To link translations, select the opposite-language post under **Paired translation / المقال المقابل** and save. Saving updates the reciprocal pair automatically, and the language switch links directly between two published, non-password-protected paired posts (otherwise it links to the opposite-language blog archive).
- **Books** currently holds catalog records. Restricted PDFs and the reader are M3. Keep restricted files out of the public Media Library.

## Teachers and Programs directories

- Open **Appearance → Customize → Tahfeez Path · Homepage → Faculty** while previewing Teachers. Edit the hero, links, highlight text and icons in English and Arabic. Keep `{prices}`, `{days}`, `{minutes}` and `{count}` where you want current plan ranges and the published teacher count to appear. The illustration shares the homepage Learn section’s arch, teacher and student artwork.

- In **Tahfeez Path → Teachers**, open a profile and add a pro for each strength you want to show. Choose an icon and enter the English and Arabic text. Use the arrows to reorder rows, then update the profile. Pros appear on the directory card and the individual profile.
- In **Tahfeez Path → Plans**, edit monthly USD prices, lessons per month, days per week, lesson length and taglines. Mark a plan as featured to highlight its row in gold. Keep at least one plan. **Load default plans** brings back the six starting rows in the editor. Click **Save plans** to publish. The Teachers page calculates the price per lesson and the ranges in the hero. Selecting a row opens the free-trial form. The separate Pricing page still uses the pricing message in Settings.
- In **Tahfeez Path → Programs**, add highlights, colored badges and a notice with an icon. Under **Directory card artwork**, leave **Featured image** selected to use the uploaded cover or choose an illustration and add short Arabic and English art titles. Choosing an illustration leaves the original image intact. The button label and caption are optional. The button opens the program details. When highlights are empty the card uses learning objectives.
- Mark a program **Featured** to place it first in the wide card. If several are marked, the first in directory order wins. If none are marked, the first published program gets the wide card. Change **Order** to adjust the sequence.

## Handle a trial request

[Settings](http://localhost:8080/wp-admin/admin.php?page=tp-academy) holds public contact details, staff inbox, placement heading, pricing message and both versions of the guarantee. Keep the free placement at 30 minutes. The duration field is for future regular lessons. Keep free rescheduling with at least 24 hours of notice and the 100% first-week satisfaction guarantee consistent in both languages.

1. Open [Trial requests](http://localhost:8080/wp-admin/admin.php?page=tp-trials). The initial email acknowledges receipt. It does not reserve a time.
2. Agree a slot with the applicant. Enter the appointment in the applicant’s displayed time zone and choose **Confirm**. WordPress stores UTC and emails the local appointment. Choose a different time if the clock change makes a time ambiguous.
3. Review delivery states. If a message failed, check mail configuration and use its retry button. A sent status means WordPress accepted the message for delivery. Check the mailbox separately.
4. Mark the follow-up status. Conversion records a staff decision only. Enrollment and class scheduling are a later milestone.

The WhatsApp link opens an editable draft with the chosen track and teacher preference. Nothing is sent automatically. Local mail stays in [Mailpit](http://localhost:8025/).

## Library and Digital Mushaf

1. Open **Tahfeez Path → Setup and examples** and choose the pages-only action to create missing pages. Check both languages. Existing assignments are preserved. If a slug already exists, assign its language and role manually and insert the matching block.
2. Use **Tahfeez Path → Books → Add Book**. Enter the English title and description in the main editor, then the Arabic title and content in Academy details. Set a portrait Featured image. Only the cover belongs in Media.
3. Choose a book category and learning level. Use the category and level administration screens to add Arabic names. Levels are shared with Programs. Set **Order** in the attributes panel, with lower numbers first.
4. In **Book access and documents**, upload a separately exported short preview and the complete PDF. Upload only documents you have rights to use. Never embed the original in the main description or upload it through Add Media. Leave a file picker blank to retain its existing file.
5. Select **Public Preview & PDF** for both documents, **Public Preview Only** for the short preview, or **Enrolled Students Only** for verified students. Until enrollment is connected the last option blocks both files, including for a signed-in administrator. No preview appears if its own file is missing.
6. Publish, check both languages in a signed-out window, and try the category and level together. To withdraw a book, return it to draft. An upload error calls for checking both files and reselecting access before publishing again. Ask your host for help if private storage is unavailable.
7. On a page or campaign, use **+ → Tahfeez Path**. Choose **Library catalog** for visitor filters, **Selected books** for a hand-picked list, or **Book collection** for a fixed category and level. Choose Menu Order, Title or Selected Order. For the latter, check books in the desired sequence. The remaining blocks are **Explore the library**, **Digital Mushaf** and **Read the Quran**. Preview both languages from the toolbar. Document buttons are intentionally absent in editor previews.
8. Use the default template for the assigned library and reader pages, or explicitly select **Academy · Library or Mushaf** on a standard page. A different template can supply its own layout. Keep the reader block or `[tahfeez_mushaf]` in the content of a template that displays page content. Use one interactive catalog and one reader per page since each uses page-wide URL parameters.
9. Open **Tahfeez Path → Digital Mushaf** to see the source and last sync. A development label means only Al-Fatihah is available. When production credentials are configured, use **Synchronize now** and check the UTC time and version. If a warning persists, follow [M3 troubleshooting](M3-CHECKS.md). Never type or repair Quran text in the editor.

The first and fourth homepage Quick Access cards link to the library and reader when assigned. Customizer destination overrides still take precedence. The footer includes both links in the tracks menu.
