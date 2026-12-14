# Editing Tahfeez Path in WordPress

Sign in at [WordPress administration](http://localhost:8080/wp-admin/). The links here open the local development site. On another installation, use the same menus in WordPress.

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
| Colors and section visibility | Homepage → Colors and layout. Toggle Grow, Milestones, Testimonials and the final invitation independently. Check contrast after color changes. |
| Extra content below the designed sections | Pages → Home or الرئيسية. Add standard WordPress blocks. |

The animation sequence and section order are part of the PHP theme. The Customizer preserves that sequence while you edit. To remove the supplied sample reviews entirely, hide Testimonials until you have approved reviews. Removing every published testimonial restores the theme examples.

## Manage public pages and records

- [Tahfeez Path → Setup and examples](http://localhost:8080/wp-admin/admin.php?page=tp-demo) has English and Arabic edit links. On a fresh installation, **Create pages and menus only** adds the page structure without fictional listings. **Populate demo academy** also creates examples for local testing. It publishes the sample listings. Use the checkboxes to move individual examples to Trash. Reruns keep previous edits and leave trashed records alone.
- Use **Pages** to edit each language separately. To replace a page, choose its role and language in **Academy page**. Keep the Arabic homepage as the parent of Arabic pages. Set the English front page under **Settings → Reading**. Use the generated privacy link, since WordPress may reserve the plain slug for its default draft.
- Use **Appearance → Menus** to set the homepage, inner-page and two footer menus in each language. The original homepage anchor links appear when its menu location is empty. If you replace them, check custom links after hiding sections.
- In **Tahfeez Path → Programs**, enter the English title and body, Arabic fields, tracks, levels, objectives and lesson lengths. One program ID serves both languages. Selecting no duration offers all three.
- In **Teachers**, enter the biography, featured image, languages, gender and verified credentials. Select an audio or video introduction from the Media Library or enter a public URL. Choose **Use URL instead** to clear the attachment. Upload approved clips of up to 60 seconds. Staff review credentials and clip length. Public profiles grant no login access.
- In **FAQs** and **Testimonials**, enter both language versions. Use **Order** to sort records. Publish new real records separately from examples. Replace the sample headings only after reviewing the records in both languages.
- **Books** currently holds catalog records. Restricted PDFs and the reader are M3. Keep restricted files out of the public Media Library.

## Handle a trial request

[Settings](http://localhost:8080/wp-admin/admin.php?page=tp-academy) holds public contact details, staff inbox, placement heading, pricing message and both versions of the guarantee. Keep the free placement at 30 minutes. The duration field is for future regular lessons. Keep free rescheduling with at least 24 hours of notice and the 100% first-week satisfaction guarantee consistent in both languages.

1. Open [Trial requests](http://localhost:8080/wp-admin/admin.php?page=tp-trials). The initial email acknowledges receipt. It does not reserve a time.
2. Agree a slot with the applicant. Enter the appointment in the applicant’s displayed time zone and choose **Confirm**. WordPress stores UTC and emails the local appointment. Choose a different time if the clock change makes a time ambiguous.
3. Review delivery states. If a message failed, check mail configuration and use its retry button. A sent status means WordPress accepted the message for delivery. Check the mailbox separately.
4. Mark the follow-up status. Conversion records a staff decision only. Enrollment and class scheduling are a later milestone.

The WhatsApp link opens an editable draft with the chosen track and teacher preference. Nothing is sent automatically. Local mail stays in [Mailpit](http://localhost:8025/).
