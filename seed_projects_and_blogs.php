<?php
define('APP_PATH', __DIR__ . '/app');
require_once __DIR__ . '/vendor/autoload.php';
require_once APP_PATH . '/config/config.php';

$db = App\Config\Database::getConnection();

// 1. Add International (UAE) and additional NCR projects (idempotent by slug)
$newProjects = [
    [
        'order_num'   => 41,
        'title'       => 'Sobha Hartland II Dubai',
        'slug'        => 'sobha-hartland-ii-dubai',
        'category'    => 'intl',
        'location'    => 'Mohammed Bin Rashid City, Dubai, UAE',
        'price_range' => 'AED 1.8M (₹4.1 Cr+)',
        'type_config' => '1, 2 & 3 BR Waterfront Residences & Villas',
        'description' => 'Sobha Hartland II is a master-planned 8-million sq. ft. waterfront sanctuary in the heart of Mohammed Bin Rashid City, Dubai. Surrounded by crystal blue lagoons, lush forest trails, and private beaches, the community delivers tax-free rental yields of 8–10% along with UAE Golden Visa eligibility for qualifying Indian investors.',
        'highlights'  => [
            'Tax-free 8–10% annual rental yield potential',
            '10-year UAE Golden Visa eligibility on qualifying investment',
            'Private crystal lagoons, boardwalks & 50% open green spaces',
            '10 minutes from Downtown Dubai, Burj Khalifa & DXB Airport'
        ],
        'cover_image' => '/assets/img/gallery/towers.jpg',
        'is_featured' => 1
    ],
    [
        'order_num'   => 42,
        'title'       => 'Danube Diamondz & Oceanz',
        'slug'        => 'danube-diamondz-oceanz-dubai',
        'category'    => 'intl',
        'location'    => 'Jumeirah Lakes Towers (JLT) & Maritime City, Dubai',
        'price_range' => 'AED 1.1M (₹2.5 Cr+)',
        'type_config' => 'Fully Furnished Studio, 1, 2 & 3 BR Residences',
        'description' => 'Danube Properties brings ultra-accessible luxury to Dubai with its signature 1% per month post-handover payment plan. Fully furnished apartments with interiors inspired by Tonino Lamborghini Casa feature over 40 resort-style amenities including sky-deck infinity pools, aquatic gyms, and open-air cinemas.',
        'highlights'  => [
            'Signature 1% per month flexible post-handover payment plan',
            'Fully furnished residences ready for immediate Airbnb / corporate leasing',
            '40+ lifestyle amenities including sky-pool, wellness spa & padel court',
            'High capital appreciation in prime JLT & Dubai Maritime City zones'
        ],
        'cover_image' => '/assets/img/gallery/topic1.png',
        'is_featured' => 1
    ],
    [
        'order_num'   => 43,
        'title'       => 'Emaar Beachfront Residences',
        'slug'        => 'emaar-beachfront-dubai-harbour',
        'category'    => 'intl',
        'location'    => 'Dubai Harbour, Palm Jumeirah Corridor, UAE',
        'price_range' => 'AED 2.6M (₹5.9 Cr+)',
        'type_config' => '1, 2, 3 & 4 BR Private Beachfront Apartments',
        'description' => 'Situated between Palm Jumeirah and Dubai Marina, Emaar Beachfront offers residents 1.5 km of pristine private beach access, panoramic Arabian Gulf views, and yacht marina living. Backed by Emaar Properties, it stands as one of the highest-liquidity luxury assets in the Middle East.',
        'highlights'  => [
            '1.5 km private gated beachfront exclusively for residents',
            'Unobstructed views of Palm Jumeirah, Dubai Marina & Bluewaters',
            'Direct access to Sheikh Zayed Road and Dubai Harbour Yacht Club',
            'Strong secondary resale demand from global HNIs and NRIs'
        ],
        'cover_image' => '/assets/img/gallery/topic2.png',
        'is_featured' => 1
    ],
    [
        'order_num'   => 44,
        'title'       => 'DAMAC Lagoons Santorini & Venice',
        'slug'        => 'damac-lagoons-dubai',
        'category'    => 'intl',
        'location'    => 'Dubailand, Hessa Street Corridor, Dubai, UAE',
        'price_range' => 'AED 2.2M (₹5.0 Cr+)',
        'type_config' => '4 & 5 BR Mediterranean Townhouses & Villas',
        'description' => 'Inspired by iconic Mediterranean coastal destinations, DAMAC Lagoons is a 45-million sq. ft. master community featuring swimmable turquoise lagoons, floating amphitheaters, and waterfront dining promenades tailored for family living and high-yield holiday rentals.',
        'highlights'  => [
            'Spacious 4 & 5 BR townhouses with private gardens & roof terraces',
            'Swimmable crystal lagoons, wave pool & waterfront retail promenade',
            'Seamless connectivity to Al Maktoum International Airport & Expo City',
            'Attractive 70/30 construction-linked payment schedule'
        ],
        'cover_image' => '/assets/img/gallery/topic3.png',
        'is_featured' => 0
    ],
    [
        'order_num'   => 45,
        'title'       => 'DLF Privana South & West',
        'slug'        => 'dlf-privana-sector-76-77',
        'category'    => 'luxury',
        'location'    => 'Sector 76–77, Southern Peripheral Road, Gurugram',
        'price_range' => '₹6.50 - 8.20 Cr',
        'type_config' => '4 BHK Ultra-Luxury Residences & Penthouses',
        'description' => 'Part of DLF’s 116-acre integrated township overlooking the Aravalli foothills, DLF Privana sets the benchmark for ultra-luxury high-rise living in New Gurugram with 88% open green landscape, private elevator lobbies, and direct access to NH-48 and SPR.',
        'highlights'  => [
            '88% open landscaped greens bordering 10,000+ acres of Aravalli greens',
            'Low-density towers with private lift lobbies & 3 car parks per unit',
            'Direct connectivity to NH-48, Dwarka Expressway & Cyber City 2',
            'Designed by world-renowned architecture & landscape partners'
        ],
        'cover_image' => '/assets/img/projects/oberoi-realty-three-sixty-north-sector-58.jpg',
        'is_featured' => 1
    ]
];

$stmtProjCheck = $db->prepare("SELECT id FROM `projects` WHERE `slug` = :slug LIMIT 1");
$stmtProjInsert = $db->prepare("INSERT INTO `projects`
    (`title`, `slug`, `category`, `location`, `price_range`, `type_config`, `description`, `highlights`, `cover_image`, `is_featured`, `is_published`, `order_num`, `created_at`)
    VALUES (:title, :slug, :cat, :loc, :price, :type, :desc, :high, :img, :feat, 1, :ord, NOW())");

$addedProjs = 0;
foreach ($newProjects as $p) {
    $stmtProjCheck->execute([':slug' => $p['slug']]);
    if (!$stmtProjCheck->fetch()) {
        $stmtProjInsert->execute([
            ':title' => $p['title'],
            ':slug'  => $p['slug'],
            ':cat'   => $p['category'],
            ':loc'   => $p['location'],
            ':price' => $p['price_range'],
            ':type'  => $p['type_config'],
            ':desc'  => $p['description'],
            ':high'  => json_encode($p['highlights'], JSON_UNESCAPED_UNICODE),
            ':img'   => $p['cover_image'],
            ':feat'  => $p['is_featured'],
            ':ord'   => $p['order_num'],
        ]);
        $addedProjs++;
    }
}
echo "Added projects: $addedProjs\n";

// 2. Expand existing 3 blog posts + add 6 rich articles across all 4 categories
$blogArticles = [
    [
        'category_id' => 1,
        'title' => "Why Real Estate Sales is India's Highest Earning Career in 2026",
        'slug'  => 'why-real-estate-sales-is-indias-highest-earning-career',
        'excerpt' => 'How institutional luxury developments in Gurugram and NCR are creating uncapped earning potential for trained property advisors.',
        'cover_image' => '/assets/img/gallery/topic1.png',
        'author_name' => 'Realty Smartz Faculty',
        'reading_time_minutes' => 5,
        'content' => <<<HTML
<p>India's residential real estate sector—particularly the Gurugram, Dwarka Expressway, and Golf Course Extension Road corridors—has entered an unprecedented institutional growth cycle. With ticket sizes shifting from ₹1.5 Cr to ₹6 Cr+, developers now rely on trained, consultative property advisors rather than traditional brokers.</p>
<h2>1. Uncapped Commission &amp; Performance Incentives</h2>
<p>Unlike conventional corporate sales roles with rigid salary caps, real estate advisory combines a stable base retainer with high-value closing incentives. A single luxury transaction in Gurugram can generate incentives equivalent to several months of traditional corporate pay.</p>
<h2>2. Rapid Career Progression</h2>
<ul>
    <li><strong>Month 1–3:</strong> Master micro-market inventory, RERA compliance, and client qualification.</li>
    <li><strong>Month 4–12:</strong> Lead independent site visits, negotiation tables, and developer briefings.</li>
    <li><strong>Year 2+:</strong> Transition into Team Lead, Portfolio Manager, or International (UAE) Desk Advisor.</li>
</ul>
<h2>3. Why Structured Training Matters</h2>
<p>At <strong>Realty Smartz Pathshala</strong>, candidates don't just learn theory—they train directly on 40+ live residential and commercial developments, mastering floor-plan analysis, payment plans, and objection handling before meeting their first HNI client.</p>
HTML
    ],
    [
        'category_id' => 3,
        'title' => '5 Core Closing Skills Every Luxury Property Consultant Needs',
        'slug'  => '5-core-closing-skills-every-luxury-property-consultant-needs',
        'excerpt' => 'Master consultative discovery, micro-market benchmarking, payment-plan structuring, and confident closing at the site lounge.',
        'cover_image' => '/assets/img/gallery/topic2.png',
        'author_name' => 'Rajesh Sharma, Sales Director',
        'reading_time_minutes' => 6,
        'content' => <<<HTML
<p>High-ticket buyers do not respond to pushy sales scripts. When a family or investor is committing ₹3 Cr to ₹10 Cr, they look for clarity, market data, and risk protection. Here are the five closing skills that separate top 1% consultants from the rest.</p>
<h2>1. Needs Discovery Before Pitching</h2>
<p>Never start a call by listing project amenities. Ask about end-use vs. investment horizon, preferred possession timeline, school/office commute, and liquidity goals. The right discovery call closes half the deal before the site visit.</p>
<h2>2. Micro-Market Price Benchmarking</h2>
<p>Always compare the target project against 2–3 competing developments on the same corridor (for example, Dwarka Expressway Sector 102–113 or SPR Sector 66–71) using price per sq. ft., loading percentage, and density per acre.</p>
<h2>3. Payment Plan Structuring</h2>
<ul>
    <li>Explain Construction-Linked Plans (CLP) vs. Subvention / 30:70 / 25:25:50 plans clearly.</li>
    <li>Break down total cash-flow milestones, stamp duty, and GST impact transparently.</li>
</ul>
<h2>4. Handling Price &amp; Possession Objections</h2>
<p>Reframe price objections around <strong>cost of waiting</strong>—showing historical appreciation across Golf Course Extension Road and upcoming metro/expressway catalysts.</p>
<h2>5. Confident Next-Step Commitment</h2>
<p>Every site walkthrough should end with a clear action item: unit shortlisting, EOI submission, or developer finance desk meeting within 48 hours.</p>
HTML
    ],
    [
        'category_id' => 4,
        'title' => 'Understanding Circle Rates, RERA, and Carpet Area Calculations',
        'slug'  => 'understanding-circle-rates-rera-carpet-area-calculations',
        'excerpt' => 'Protect your buyers and close with confidence by mastering HRERA norms, carpet vs. super area ratios, and stamp duty rules.',
        'cover_image' => '/assets/img/gallery/topic3.png',
        'author_name' => 'Legal & Advisory Desk',
        'reading_time_minutes' => 5,
        'content' => <<<HTML
<p>Regulatory fluency is the backbone of buyer trust in modern Indian real estate. Every Realty Smartz advisor must be able to explain RERA protections, area definitions, and registration costs in plain, accurate language.</p>
<h2>1. Carpet Area vs. Built-Up vs. Super Built-Up Area</h2>
<ul>
    <li><strong>RERA Carpet Area:</strong> The net usable floor area of an apartment, excluding external walls, service shafts, and exclusive balcony/verandah areas (which are measured separately).</li>
    <li><strong>Built-Up Area:</strong> Carpet area plus wall thickness and balconies/terraces.</li>
    <li><strong>Super Built-Up (Saleable) Area:</strong> Built-up area plus proportionate share of common areas such as lobbies, lift shafts, clubhouse, and staircases.</li>
</ul>
<h2>2. Why HRERA Registration Matters</h2>
<p>Under the Real Estate (Regulation and Development) Act, developers must deposit 70% of project collections into a dedicated escrow account, adhere to sanctioned layouts, and deliver within committed timelines—giving buyers statutory protection against delays.</p>
<h2>3. Circle Rates &amp; Stamp Duty Planning</h2>
<p>Circle rate is the minimum government-assessed value per sq. ft./sq. yd. for property registration. Advising clients early on stamp duty (typically 5%–7% in Haryana depending on gender and municipal limits) prevents last-minute surprises at possession.</p>
HTML
    ],
    [
        'category_id' => 2,
        'title' => 'Dwarka Expressway & SPR: The Top Growth Corridors of 2026',
        'slug'  => 'dwarka-expressway-spr-top-growth-corridors-2026',
        'excerpt' => 'Infrastructure catalysts, Grade-A developer launches, and rental yield trends shaping Gurugram real estate in 2026.',
        'cover_image' => '/assets/img/projects/adani-the-marq-sector-102a.jpg',
        'author_name' => 'Market Research Desk',
        'reading_time_minutes' => 6,
        'content' => <<<HTML
<p>With the full operationalization of the 16-lane Dwarka Expressway and rapid upgrades along the Southern Peripheral Road (SPR), Gurugram's luxury residential map has expanded far beyond Golf Course Road.</p>
<h2>1. Dwarka Expressway (Sectors 102–113)</h2>
<p>Zero-km connectivity to Delhi, IGI Airport Terminal 3, Yashobhoomi Convention Centre, and the upcoming Diplomatic Enclave has driven massive institutional interest from developers like Adani, Smartworld, M3M, Godrej, and BPTP.</p>
<h2>2. Southern Peripheral Road &amp; Golf Course Extension (Sectors 63–77)</h2>
<ul>
    <li>Direct link between Golf Course Extension Road, Sohna Elevated Corridor, and NH-48.</li>
    <li>Home to flagship ultra-luxury launches including DLF Privana, Sobha Crescent, and Smartworld Edition.</li>
</ul>
<h2>3. What This Means for Property Advisors</h2>
<p>Buyers looking for 20%–35% medium-term appreciation and strong corporate leasing demand are actively allocating capital across these two corridors—making inventory mastery here essential for every advisor.</p>
HTML
    ],
    [
        'category_id' => 2,
        'title' => 'Dubai Real Estate for Indian & NRI Investors: 2026 Playbook',
        'slug'  => 'dubai-real-estate-indian-nri-investors-2026',
        'excerpt' => 'Why Indian HNIs are diversifying into Sobha Hartland II, Emaar Beachfront, and Danube properties for 8–10% tax-free yields.',
        'cover_image' => '/assets/img/gallery/towers.jpg',
        'author_name' => 'International Desk',
        'reading_time_minutes' => 5,
        'content' => <<<HTML
<p>Dubai has emerged as the #1 international real estate destination for Indian and NRI investors. Zero annual property tax, zero capital gains tax, and USD-pegged rental income make UAE waterfront assets a powerful portfolio diversifier.</p>
<h2>Key Advantages for Indian Buyers</h2>
<ul>
    <li><strong>High Net Rental Yields:</strong> 7%–10% annual rental returns in prime communities like MBR City, JLT, and Dubai Harbour.</li>
    <li><strong>10-Year UAE Golden Visa:</strong> Available on qualifying property investments of AED 2 Million+ (approx. ₹4.5 Cr+).</li>
    <li><strong>Flexible Developer Payment Plans:</strong> Post-handover 1% monthly plans (Danube) and 60:40 / 70:30 schedules (Sobha, Emaar, DAMAC).</li>
</ul>
<h2>Advisory Note on LRS &amp; Compliance</h2>
<p>Resident Indians investing abroad must follow RBI's Liberalised Remittance Scheme (LRS) limits ($250,000 per financial year per individual) through authorized AD-I banks—something our International Desk guides clients through step-by-step.</p>
HTML
    ],
    [
        'category_id' => 3,
        'title' => 'Mastering the Luxury Site Visit: From Pickup to Booking Table',
        'slug'  => 'mastering-luxury-site-visit-pickup-to-booking-table',
        'excerpt' => 'A step-by-step SOP for conducting high-conversion site walkthroughs that build excitement and confidence.',
        'cover_image' => '/assets/img/projects/godrej-miraya-sector-43.jpg',
        'author_name' => 'Training & Mentorship Team',
        'reading_time_minutes' => 5,
        'content' => <<<HTML
<p>In luxury real estate, the site visit is where analytical buyers become emotionally invested. A well-orchestrated 60-minute walkthrough can triple your conversion ratio.</p>
<h2>Phase 1: Pre-Visit Preparation</h2>
<ul>
    <li>Confirm the client's exact arrival time and share a Google Pin + gate pass 2 hours prior.</li>
    <li>Keep 2–3 pre-selected unit numbers (preferred floor, facing, Vastu alignment) ready with cost sheets.</li>
</ul>
<h2>Phase 2: The Walkthrough Sequence</h2>
<p>Start with the <strong>macro location &amp; approach road</strong>, move to the <strong>scale model and clubhouse</strong>, and finish at the <strong>sample apartment</strong> where the family can visualize daily life on the deck balcony.</p>
<h2>Phase 3: Closing Lounge Discipline</h2>
<p>Never leave the discussion open-ended. Review the cost sheet line-by-line, clarify club/EDC/IDC charges, and invite the client to lock their preferred unit before inventory moves.</p>
HTML
    ],
    [
        'category_id' => 1,
        'title' => 'Fresher to ₹1 Lakh+/Month: Your First 90 Days at Realty Smartz',
        'slug'  => 'fresher-to-1-lakh-month-first-90-days-realty-smartz',
        'excerpt' => 'A realistic 30-60-90 day roadmap showing how fresh graduates build pipeline, close their first deal, and scale income.',
        'cover_image' => '/assets/img/projects/smart-world-one-dxp-sector-113.jpg',
        'author_name' => 'Placement Director',
        'reading_time_minutes' => 5,
        'content' => <<<HTML
<p>Many fresh graduates hesitate to enter real estate because they assume it requires years of prior connections. At Realty Smartz Pathshala, our structured 90-day onboarding turns disciplined freshers into confident dealmakers.</p>
<h2>Days 1–30: Foundation &amp; Product Mastery</h2>
<p>Complete your Pathshala onboarding, study top Gurugram developers (DLF, Godrej, Smartworld, M3M, Adani, Signature Global), and conduct 10+ guided site familiarization tours.</p>
<h2>Days 31–60: Qualified Lead Handling &amp; Co-Closing</h2>
<ul>
    <li>Handle warm inbound enquiries using CRM follow-up cadences.</li>
    <li>Shadow senior closers during live client negotiations and booking formalities.</li>
</ul>
<h2>Days 61–90: Independent Pipeline &amp; First Closings</h2>
<p>By month three, consistent advisors manage 15–20 active site visits per month—setting up repeatable monthly closings and long-term referral income.</p>
HTML
    ],
    [
        'category_id' => 4,
        'title' => 'Builder-Buyer Agreement (BBA) & Possession Checklist for Consultants',
        'slug'  => 'builder-buyer-agreement-possession-checklist-consultants',
        'excerpt' => 'Key clauses every property advisor should verify in an Allotment Letter, BBA, and Occupancy Certificate before handover.',
        'cover_image' => '/assets/img/projects/sobha-crescent-sector-63a.jpg',
        'author_name' => 'Legal & Advisory Desk',
        'reading_time_minutes' => 5,
        'content' => <<<HTML
<p>A great property consultant stays beside the buyer from Expression of Interest (EOI) all the way to key handover. Understanding the legal milestones protects both your client and your long-term reputation.</p>
<h2>1. Key Documents in the Transaction Lifecycle</h2>
<ul>
    <li><strong>EOI / Application Form:</strong> Locks unit priority and initial booking amount.</li>
    <li><strong>Allotment Letter:</strong> Confirms unit number, tower, floor, carpet/super area, and payment schedule.</li>
    <li><strong>Registered Builder-Buyer Agreement (BBA):</strong> Executed once 10% of the total consideration is paid, governed by RERA model agreement norms.</li>
</ul>
<h2>2. Possession &amp; OC Verification</h2>
<p>Before final demand payment, verify the developer's Occupancy Certificate (OC), completion of promised clubhouse/utility connections, and snag-list inspection inside the apartment.</p>
HTML
    ],
    [
        'category_id' => 3,
        'title' => 'How to Handle High-Net-Worth (HNI) Objections Without Discounting',
        'slug'  => 'handle-hni-objections-without-discounting',
        'excerpt' => 'Proven consultative frameworks to defend developer pricing, build urgency, and protect deal value.',
        'cover_image' => '/assets/img/projects/trump-towers-delhi-ncr-sector-65.jpg',
        'author_name' => 'Realty Smartz Faculty',
        'reading_time_minutes' => 4,
        'content' => <<<HTML
<p>When a buyer asks "Can you get me a better rate?" or says "I'll think about it next month," inexperienced salespeople immediately ask for discounts. Top closers protect value by elevating the conversation.</p>
<h2>1. Separate Price from Value</h2>
<p>Show why Grade-A developers hold pricing power: superior construction quality, timely delivery track record, higher rental occupancy, and stronger resale liquidity 3–5 years down the line.</p>
<h2>2. Use Scarcity Ethically</h2>
<ul>
    <li>Highlight genuinely limited inventory—such as corner park-facing stacks, higher floors, or pre-revision price slabs.</li>
    <li>Quantify the exact rupee impact of waiting for the next developer price revision.</li>
</ul>
HTML
    ]
];

$stmtBlogCheck = $db->prepare("SELECT id FROM `blog_posts` WHERE `slug` = :slug LIMIT 1");
$stmtBlogUpdate = $db->prepare("UPDATE `blog_posts` SET `category_id` = :cat, `title` = :title, `excerpt` = :exc, `content` = :cont, `cover_image` = :img, `author_name` = :auth, `reading_time_minutes` = :rt, `is_published` = 1, `is_archived` = 0 WHERE `id` = :id");
$stmtBlogInsert = $db->prepare("INSERT INTO `blog_posts` (`category_id`, `title`, `slug`, `excerpt`, `content`, `cover_image`, `author_name`, `reading_time_minutes`, `is_published`, `is_archived`, `published_at`, `created_at`) VALUES (:cat, :title, :slug, :exc, :cont, :img, :auth, :rt, 1, 0, DATE_SUB(NOW(), INTERVAL :days DAY), NOW())");

$updatedBlogs = 0;
$addedBlogs = 0;
foreach ($blogArticles as $idx => $b) {
    $stmtBlogCheck->execute([':slug' => $b['slug']]);
    $existing = $stmtBlogCheck->fetch();
    if ($existing) {
        $stmtBlogUpdate->execute([
            ':cat'   => $b['category_id'],
            ':title' => $b['title'],
            ':exc'   => $b['excerpt'],
            ':cont'  => $b['content'],
            ':img'   => $b['cover_image'],
            ':auth'  => $b['author_name'],
            ':rt'    => $b['reading_time_minutes'],
            ':id'    => $existing['id']
        ]);
        $updatedBlogs++;
    } else {
        $stmtBlogInsert->execute([
            ':cat'   => $b['category_id'],
            ':title' => $b['title'],
            ':slug'  => $b['slug'],
            ':exc'   => $b['excerpt'],
            ':cont'  => $b['content'],
            ':img'   => $b['cover_image'],
            ':auth'  => $b['author_name'],
            ':rt'    => $b['reading_time_minutes'],
            ':days'  => $idx * 2
        ]);
        $addedBlogs++;
    }
}
echo "Updated blogs: $updatedBlogs, Added blogs: $addedBlogs\n";
