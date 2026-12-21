=== BlueWorx Client | PadlX ===
Requires at least: 6.3
Requires PHP: 7.4
Stable tag: 1.20.5

PadlX membership sign-up and thank-you pages, founding renewal dates, the checkout schedule, the under-18 pop-up and the documents email.

== Description ==

The first time it runs this creates two draft pages:

* Join PADLX (/join-padlx) – the sign-up form. Answers are saved to the member's user profile (an account is created if the email doesn't match one), then the member goes to checkout for the pass they chose.
* Thank you (/thank-you) – shown after payment.

Founding members can be filtered on the Users screen. Checkout links, the notification email and the WhatsApp link are under Users → Founding Members.

Membership start date (same screen): founding members who pay before the start date have their first renewal moved to one month or one year after it, so they are not billed again until a full period after opening. Nobody is charged extra. Existing founding members can be previewed and moved with one button, and every change is logged.

== Changelog ==

= 1.20.5 =
* The Founding Membership page has its founding sign-up form back, for members you invite. People choose annual ($2,519) or monthly ($229) and go on to the Founding Membership checkout. There is no closing date or spot limit, and the old opening dates are gone. Join PADLX is unchanged.

= 1.20.4 =
* The Founding Membership page shows again at its own address instead of sending visitors to Join PADLX.

= 1.20.2 =
* Updated the shared page lock to 1.2.1. A client login can still change words, photos, links and lists, and show or hide a section. On Spectra sections it can no longer change the design, or widen a narrow section by accident. The editor now offers clients only standard, Spectra, SureForms and the site’s own blocks.

= 1.20.1 =
* On Join PADLX, each pass now shows its peak and off-peak prices in large numbers, without the "from, for … hours" line. "Bring up to 10 people" is gone from the Family and Corporate passes.

= 1.20.0 =
* Old founding-sale code is gone: the waitlist form, the 150-number list, the founding spots counter and the gift voucher request form (vouchers are now sold through Square). The founding waitlist stays on the settings screen to read. Founding renewal dates, the documents email and the founding paid email are unchanged.

= 1.19.1 =
* The team now gets an email when an XPass, Family or Corporate pass is paid for, saying which pass it was, with the buyer’s sign-up answers. Founding Membership emails are unchanged.

= 1.19.0 =
* A new Join PADLX page under the site's own menu and footer, selling XPass, Family and the new Corporate pass. Premier just says coming soon. The questions appear once a pass is chosen.
* A new, simple thank-you page after paying, in place of the Welcome page.
* Both arrive as drafts. Publishing one puts it to work, and the old page's address then leads to it. Turning it back into a draft brings the old page back.
* The Family pass shows its real terms, and XPass is for Burleigh Heads only. Add the Corporate checkout links under Users → Founding Members; until then people are asked to email.

= 1.18.0 =
* Pages can now be built from WordPress's own blocks and SureForms and still match the Figma design, so the team can edit every heading, picture and button.
* The site header and footer can be built as blocks too: the menu with its drop-downs, the phone menu, and the footer with the large logo.
* The text fonts load from the site itself instead of Google, so visitors see the right fonts before they accept cookies.
* Emails on the blocked list are turned away by SureForms forms as well.

= 1.17.0 =
* The live pages now match the signed-off Figma design: form labels, choice pills and FAQs no longer pick up the theme's bold text and boxes, the coach panel shows again, and the Home, pass, Premier, newsletter and "More ways to play" sections are laid out as designed.
* On updating, the Home page puts the intro above the photo hero and gives the Family passes the darker cream, and the Coaching form uses the signed-off level hint and thank-you message. Anything already changed by hand is left alone, and each page's old content is kept.
* The thank-you card on enquiry forms has a tick and can take a second paragraph.
* The Aero Matics heading font is found wherever it is uploaded in the media library, and administrators can now upload .woff and .woff2 files.
* The sign-up page uses the signed-off photo and wording for the T-shirt question, and the Home Ways to play photos are the right way round.

= 1.16.2 =
* The WhatsApp link on the sign-up welcome page, and on new Home and Ways to play pages, now goes to the working PADLX group.

= 1.16.1 =
* The BlueWorx Enhance theme no longer prints the page name above the hero on pages built from sections.

= 1.16.0 =
* New Christmas parties and Corporate events pages, built from locked page sections, in olive and navy. Start one from Pages → Add New and pick it under "PadlX pages".
* Their enquiry form asks for company, group size, preferred date and a message, and needs an email so the team can send options. Enquiries are emailed to the team and listed under Users → Founding Members.
* A new Gift vouchers page. Vouchers can't be paid for online yet, so the form sends the request to the team to take payment and send the voucher, and thanks the buyer by email.
* Call-to-action bands now show in olive, navy and charcoal as well as terracotta.

= 1.15.0 =
* A new Home page, built from locked page sections: hero, centres that turn over to show hours and prices, Premier (coming soon), XPass and Family passes, FAQs and a newsletter sign-up.
* Newsletter sign-ups go to the Klaviyo list set on the section. Until a list is set, each sign-up is emailed to the team.
* The sign-up page now sells XPass and Family passes, peak or off-peak, with Premier shown as coming soon. The founding wording and the waiting list are gone. Set each pass's checkout link under Users → Founding Members; until then people are asked to email.
* The welcome page greets people for the pass they bought, without the founding wording or the three phases. Its WhatsApp button goes to the main PADLX community.

= 1.14.0 =
* New Coaching and Ways to play pages, built from locked page sections instead of Elementor. Start one from Pages → Add New and pick it under "PadlX pages".
* A register-interest form for coaching. Each enquiry is emailed to the coach, listed under Users → Founding Members, and the person gets a thank-you email.

= 1.13.0 =
* When all 150 founding spots are taken, the Founding Membership page becomes a waitlist sign-up. Each sign-up is emailed to the team and listed under Users → Founding Members.
* Automatic tests now cover the page while spots are open and once they are sold out.

= 1.12.1 =
* Founding memberships close at 9pm on Monday 30 November, to match the emails.

= 1.12.0 =
* Burleigh opens on Wednesday 25 November, with founding members playing free until 30 November. Shown on the sign-up and welcome pages.
* The $300 wallet offer is extended to 9pm on Wednesday 25 November, then disappears from the sign-up page by itself.
* Founding memberships close at the end of Monday 30 November. The sign-up page then becomes a short form to leave details, which are emailed to the team.

= 1.11.0 =
* The sign-up email to the team now arrives once someone has paid, not when they reach checkout.
* Block emails or whole domains from the sign-up and waitlist forms, under Users → Founding Members.
* Forms sent faster than a person could fill them in are turned away, and a Cloudflare "not a robot" box can be switched on.

= 1.10.1 =
* The WhatsApp community link now goes to the new group.

= 1.10.0 =
* The founding offer on the sign-up page now says to confirm before 17 November, in both places.
* The plugin now updates itself on the site when a new version is released.

= 1.9.0 =
* The documents email now shows only the price for the plan the member chose, monthly or annual.
* When all 150 founding spots are taken, the sign-up page turns into a waitlist form (name, email, mobile). Each person is emailed to the team and listed under Users → Founding Members.

= 1.8.0 =
* The date of birth field works on phones: type the digits and the slashes are added for you.
* The founding offer wording at the top of the sign-up page now matches the summary.
* The founding member list accepts people past the 150 without a number; they can still sign up and the sign-up email flags them as waiting for a number.

= 1.7.0 =
* Paste the founding member list under Users → Founding Members, and each member gets their number automatically when they sign up with that email.

= 1.6.0 =
* Each user now has a member number field on their profile, and each number can only be used once. The welcome page, sign-up email and Users list show this number instead of a website number.

= 1.5.0 =
* The PADLX Site Fixes plugin is now part of this plugin: the membership schedule and tick box at checkout, the under-18 pop-up and the documents email. If the old plugin is still on, it is switched off automatically and can then be deleted.
* Checkout and the documents email show the final Founding Membership schedule, and the under-18 pop-up uses the final wording.
* The Terms & Conditions and Privacy Policy pages can now appear in search.
* Settings for these are under Settings → PADLX Membership Documents.

= 1.4.3 =
* The Join on WhatsApp button on the welcome page now goes to the PADLX WhatsApp community.

= 1.4.2 =
* The sign-up and welcome pages now say membership starts on 1 December 2026.

= 1.4.1 =
* The sign-up page fills in the email from the payment email link, so members pay with the address they reserved with.

= 1.4.0 =
* Welcome page now has a Download the Playtomic app button and a Join on WhatsApp button. Add both links under Users → Founding Members.

= 1.3.1 =
* Fixed the sign-up form sending people to the home page instead of checkout.

= 1.3.0 =
* Founding members who pay before the membership start date now first renew one month or one year after that date, not after the day they paid.
* New "Existing founding members" preview and apply button, and a log of every renewal date moved.

= 1.2.1 =
* Opening phases now show November and December.

= 1.2.0 =
* Sign-up answers are now saved to each member's user profile, with a Founding members filter on the Users screen.
* If the email doesn't match an account, one is created.
* Settings moved to Users → Founding Members.

= 1.1.1 =
* Plugin renamed to BlueWorx Client | PadlX.

= 1.1.0 =
* Member numbers are now each member's user ID.
* Checkout links for the annual and monthly Founding prices are built in.
* The welcome page now lives at /welcome.

= 1.0.0 =
* New founding member sign-up page and welcome page, built from the Figma designs.
