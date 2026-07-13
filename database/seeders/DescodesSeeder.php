<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DescodesSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdminUser();
        $this->seedSettings();
        $this->seedHomePage();
        $this->seedAboutPage();
        $this->seedProgramsPage();
        $this->seedImpactPage();
        $this->seedContactPage();
    }

    protected function seedAdminUser(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@descodesuganda.org'],
            [
                'name' => 'Site Administrator',
                'password' => Hash::make('Descodes@2025'),
                'is_admin' => true,
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }

    protected function seedSettings(): void
    {
        $settings = [
            'site_name' => 'Descodes Uganda Holdings',
            'tagline' => 'Decoding Ideas. Empowering Growth.',
            'sub_tagline' => 'Tech Incubation & Acceleration Hub',
            'org_status' => 'Not-for-Profit | Company Limited by Guarantee',
            'logo_path' => '',
            'favicon_path' => '',
            'address' => 'Kampala, Uganda | East Africa',
            'email' => 'info@descodesuganda.org',
            'website' => 'www.descodesuganda.org',
            'phone' => '+256 700 000 000',
            'facebook_url' => '',
            'twitter_url' => '',
            'linkedin_url' => '',
            'instagram_url' => '',
            'color_primary' => '#0F2A44',
            'color_secondary' => '#1E8A8A',
            'color_accent' => '#E7A93B',
            'footer_text' => '© 2025 Descodes Uganda Holdings. All rights reserved.',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::set($key, $value);
        }
    }

    protected function seedHomePage(): void
    {
        $page = Page::updateOrCreate(
            ['slug' => 'home'],
            [
                'title' => 'Home',
                'meta_description' => 'Descodes Uganda Holdings - Tech Incubation & Acceleration Hub. Decoding Ideas. Empowering Growth.',
                'show_in_menu' => true, 'menu_order' => 1, 'is_published' => true, 'template' => 'home',
            ]
        );

        $hero = $page->sections()->updateOrCreate(['section_key' => 'hero'], [
            'section_type' => 'hero', 'sort_order' => 1,
            'title' => 'Decoding Ideas. Empowering Growth.',
            'subtitle' => 'Tech Incubation & Acceleration Hub',
            'content' => 'Not-for-Profit | Company Limited by Guarantee — Kampala, Uganda | East Africa | 2025',
        ]);

        $about = $page->sections()->updateOrCreate(['section_key' => 'about_intro'], [
            'section_type' => 'about_stats', 'sort_order' => 2,
            'title' => 'About Descodes Uganda', 'subtitle' => 'WHO WE ARE',
            'content' => "Descodes Uganda Holdings is a premier not-for-profit Tech Incubation and Acceleration Hub, registered as a Company Limited by Guarantee. We are a collaborative co-working and innovation ecosystem where bold ideas meet disciplined execution. We exist at the intersection of technology, strategy, and entrepreneurship — addressing Africa's most pressing development challenge: the gap between innovative ideas and scalable, investment-ready enterprises.",
        ]);
        $about->items()->delete();
        $about->items()->createMany([
            ['title' => '6', 'subtitle' => 'Strategic Sectors', 'description' => 'Our integrated model combines startup incubation, business advisory, digital transformation, capital readiness programming, and strategic market linkages all under one roof.', 'icon' => 'layers', 'sort_order' => 1],
            ['title' => '5', 'subtitle' => 'Support Pillars', 'description' => 'End-to-end, founder-centric support across every stage of the entrepreneurship journey.', 'icon' => 'grid', 'sort_order' => 2],
            ['title' => '1', 'subtitle' => 'Integrated Ecosystem', 'description' => 'Through our sector-focused approach, we nurture innovators across Agritech, EdTech, FinTech, HealthTech, ClimateTech, and the Creative Economy.', 'icon' => 'hub', 'sort_order' => 3],
        ]);

        $timeline = $page->sections()->updateOrCreate(['section_key' => 'growth_pathway'], [
            'section_type' => 'timeline', 'sort_order' => 3,
            'title' => 'Our Growth Pathway',
            'subtitle' => 'Every founder moves through a structured journey — from idea to investment-ready enterprise.',
            'content' => 'Each stage is supported with measurable milestones, structured mentorship & bespoke programming.',
        ]);
        $timeline->items()->delete();
        $timeline->items()->createMany([
            ['title' => '01', 'subtitle' => 'IDEA', 'description' => 'Ideation support, concept validation, problem-market fit.', 'icon' => 'bulb', 'color' => '#E7A93B', 'sort_order' => 1],
            ['title' => '02', 'subtitle' => 'VALIDATION', 'description' => 'Prototype development, MVP testing, customer discovery.', 'icon' => 'check', 'color' => '#1E8A8A', 'sort_order' => 2],
            ['title' => '03', 'subtitle' => 'TRACTION', 'description' => 'Revenue pilots, early customers, product-market fit.', 'icon' => 'trend', 'color' => '#C0522D', 'sort_order' => 3],
            ['title' => '04', 'subtitle' => 'INVESTMENT', 'description' => 'Investor readiness, due diligence preparation, capital access.', 'icon' => 'coins', 'color' => '#3D6E8C', 'sort_order' => 4],
            ['title' => '05', 'subtitle' => 'SCALE', 'description' => 'Market expansion, operational excellence, regional growth.', 'icon' => 'rocket', 'color' => '#6C4A9C', 'sort_order' => 5],
        ]);

        $promise = $page->sections()->updateOrCreate(['section_key' => 'promise'], [
            'section_type' => 'promise', 'sort_order' => 4,
            'title' => 'Our Promise to Partners',
            'content' => 'We decode potential — and turn it into measurable, lasting impact.',
        ]);
        $promise->items()->delete();
        $promise->items()->createMany([
            ['title' => 'We build founders', 'description' => 'Not just incubees.', 'icon' => 'user', 'sort_order' => 1],
            ['title' => 'We structure growth', 'description' => 'Not just programs.', 'icon' => 'chart', 'sort_order' => 2],
            ['title' => 'We unlock capital', 'description' => 'Not just awareness.', 'icon' => 'unlock', 'sort_order' => 3],
            ['title' => 'We enable scale', 'description' => 'Not just survival.', 'icon' => 'scale', 'sort_order' => 4],
        ]);

        $page->sections()->updateOrCreate(['section_key' => 'cta'], [
            'section_type' => 'cta', 'sort_order' => 5,
            'title' => 'Get In Touch',
            'content' => 'Kampala, Uganda | www.descodesuganda.org | info@descodesuganda.org',
        ]);
    }

    protected function seedAboutPage(): void
    {
        $page = Page::updateOrCreate(
            ['slug' => 'about'],
            [
                'title' => 'About Us',
                'meta_description' => 'Learn about Descodes Uganda Holdings, our vision, mission and core values.',
                'show_in_menu' => true, 'menu_order' => 2, 'is_published' => true, 'template' => 'about',
            ]
        );

        $page->sections()->updateOrCreate(['section_key' => 'intro'], [
            'section_type' => 'richtext', 'sort_order' => 1,
            'title' => 'About Descodes Uganda Holdings',
            'content' => "Descodes Uganda is a not-for-profit technology incubation and acceleration hub dedicated to strengthening Uganda's innovation ecosystem by transforming high-potential entrepreneurs, startups, and growth-stage enterprises into sustainable, scalable, and investment-ready businesses that contribute to inclusive economic development. Founded in 2024, through tailored incubation, acceleration, business advisory, and innovation support services, we equip founders with the skills, networks, and resources needed to transform promising ideas into resilient enterprises that create jobs, attract investment, and contribute to Uganda's long-term development.<br><br>At Descodes Uganda Holdings, we recognize that some of the most promising solutions to Africa's social and economic challenges already exist in the minds of entrepreneurs, innovators, and young business leaders. Descodes was established to bridge the gap between innovative ideas and scalable, investment-ready enterprises.",
        ]);

        $vm = $page->sections()->updateOrCreate(['section_key' => 'vision_mission'], [
            'section_type' => 'two_col', 'sort_order' => 2, 'title' => 'Vision & Mission',
        ]);
        $vm->items()->delete();
        $vm->items()->createMany([
            ['title' => 'OUR VISION', 'description' => 'To build an inclusive and thriving innovation ecosystem where entrepreneurs and enterprises harness technology, innovation, and strategic partnerships to solve pressing development challenges, create sustainable livelihoods, and drive equitable economic growth across emerging markets.', 'icon' => 'eye', 'sort_order' => 1],
            ['title' => 'OUR MISSION', 'description' => 'To empower startups, SMEs, and entrepreneurs with the capabilities, networks, resources, and investment readiness support needed to build resilient, scalable, and impact-driven enterprises that generate sustainable economic and social value.', 'icon' => 'target', 'sort_order' => 2],
        ]);

        $values = $page->sections()->updateOrCreate(['section_key' => 'core_values'], [
            'section_type' => 'card_grid', 'sort_order' => 3, 'title' => 'Our Core Values',
        ]);
        $values->items()->delete();
        $values->items()->createMany([
            ['title' => 'Innovation', 'description' => 'Embracing creativity & technology to solve real-world challenges.', 'icon' => 'bulb', 'sort_order' => 1],
            ['title' => 'Integrity', 'description' => 'Operating with transparency, accountability & ethical discipline.', 'icon' => 'shield', 'sort_order' => 2],
            ['title' => 'Impact', 'description' => 'Every program measured by real change in lives & communities.', 'icon' => 'impact', 'sort_order' => 3],
            ['title' => 'Inclusion', 'description' => 'Championing women, youth & underserved entrepreneurs.', 'icon' => 'inclusion', 'sort_order' => 4],
            ['title' => 'Sustainability', 'description' => 'Building enterprises designed to endure and grow sustainably.', 'icon' => 'leaf', 'sort_order' => 5],
            ['title' => 'Collaboration', 'description' => 'Connecting founders, investors & markets — not silos.', 'icon' => 'collab', 'sort_order' => 6],
        ]);
    }

    protected function seedProgramsPage(): void
    {
        $page = Page::updateOrCreate(
            ['slug' => 'programs'],
            [
                'title' => 'Programs & Sectors',
                'meta_description' => 'Our six strategic verticals and integrated support model.',
                'show_in_menu' => true, 'menu_order' => 3, 'is_published' => true, 'template' => 'programs',
            ]
        );

        $verticals = $page->sections()->updateOrCreate(['section_key' => 'verticals'], [
            'section_type' => 'card_grid', 'sort_order' => 1,
            'title' => 'Our Six Strategic Verticals',
            'subtitle' => "Focusing on sectors that drive Uganda's economy and offer the greatest scalable innovation opportunity.",
        ]);
        $verticals->items()->delete();
        $verticals->items()->createMany([
            ['title' => 'Agritech & Food Systems', 'subtitle' => '01', 'description' => 'Digitising agriculture, supply chains & agri-financing. Key Impact Areas: Increased farmer incomes and productivity, reduced post-harvest losses, stronger agricultural value chain integration.', 'icon' => 'leaf', 'color' => '#3D7A4A', 'sort_order' => 1],
            ['title' => 'EdTech & Skills Development', 'subtitle' => '02', 'description' => 'Digital learning, TVET & workforce readiness. Key Impact Areas: Improved access to quality education, increased youth employability, enhanced workforce digital readiness.', 'icon' => 'book', 'color' => '#3D6E8C', 'sort_order' => 2],
            ['title' => 'FinTech & Digital Commerce', 'subtitle' => '03', 'description' => 'Financial inclusion, mobile payments & SME lending. Key Impact Areas: Increased access to capital for SMEs, greater financial inclusion, strengthened digital commerce ecosystems.', 'icon' => 'coins', 'color' => '#C97A2B', 'sort_order' => 3],
            ['title' => 'HealthTech', 'subtitle' => '04', 'description' => 'Telemedicine, digital health records & analytics. Key Impact Areas: Expanded and affordable healthcare access, reduced cost of care delivery, improved healthcare system efficiency.', 'icon' => 'health', 'color' => '#B3402F', 'sort_order' => 4],
            ['title' => 'ClimateTech & Green Innovation', 'subtitle' => '05', 'description' => 'Renewables, circular economy & sustainable mobility. Key Impact Areas: Reduced environmental footprint, climate-resilient business models, green job creation.', 'icon' => 'globe', 'color' => '#2E8B7A', 'sort_order' => 5],
            ['title' => 'Creative & Digital Economy', 'subtitle' => '06', 'description' => 'Digital content, gaming & creative IP monetisation. Key Impact Areas: Formalization and scaling of creative enterprises, increased global competitiveness, sustainable income for creatives.', 'icon' => 'palette', 'color' => '#6C4A9C', 'sort_order' => 6],
        ]);

        $support = $page->sections()->updateOrCreate(['section_key' => 'support_model'], [
            'section_type' => 'columns', 'sort_order' => 2,
            'title' => 'Integrated Support Model',
            'subtitle' => 'Descodes Uganda Holdings provides end-to-end, founder-centric support across every stage of the entrepreneurship journey.',
        ]);
        $support->items()->delete();
        $support->items()->createMany([
            ['title' => 'Incubation & Acceleration', 'description' => 'Cohort-based sector programs, structured mentorship, demo days & investor showcases.', 'icon' => 'incubate', 'sort_order' => 1],
            ['title' => 'Business Development Services', 'description' => 'Market validation frameworks, strategic planning, governance structuring, branding & growth strategy.', 'icon' => 'briefcase', 'sort_order' => 2],
            ['title' => 'Digital Transformation', 'description' => 'Financial systems strengthening, IT infrastructure setup, process automation, data systems advisory.', 'icon' => 'digital', 'sort_order' => 3],
            ['title' => 'Capital Readiness', 'description' => 'Digital presence optimisation, financial modelling, investor readiness bootcamps, due diligence preparation.', 'icon' => 'capital', 'sort_order' => 4],
            ['title' => 'Market Access & Partnerships', 'description' => 'Access to angels, VCs & DFIs, corporate pilots, government partnerships, regional expansion pathways.', 'icon' => 'partnership', 'sort_order' => 5],
        ]);
    }

    protected function seedImpactPage(): void
    {
        $page = Page::updateOrCreate(
            ['slug' => 'impact'],
            [
                'title' => 'Impact & Partners',
                'meta_description' => 'Our impact ambition and why partners choose Descodes Uganda.',
                'show_in_menu' => true, 'menu_order' => 4, 'is_published' => true, 'template' => 'impact',
            ]
        );

        $impact = $page->sections()->updateOrCreate(['section_key' => 'impact_ambition'], [
            'section_type' => 'card_grid', 'sort_order' => 1, 'title' => 'Our Impact Ambition',
        ]);
        $impact->items()->delete();
        $impact->items()->createMany([
            ['title' => 'Startup Pipeline', 'description' => 'A robust portfolio of incubated, accelerated startups ready for investment & scale.', 'icon' => 'pipeline', 'sort_order' => 1],
            ['title' => 'Digital Economy', 'description' => 'A strengthened Ugandan digital economy with enterprises operating through technology.', 'icon' => 'digital', 'sort_order' => 2],
            ['title' => 'Job Creation', 'description' => 'Significant employment generated across Agritech, EdTech, FinTech, Health & ClimateTech.', 'icon' => 'jobs', 'sort_order' => 3],
            ['title' => 'Inclusive Growth', 'description' => 'Targeted support for women-led and youth-led enterprises — no segment left behind.', 'icon' => 'inclusion', 'sort_order' => 4],
            ['title' => 'Capital Mobilisation', 'description' => 'Increased investment flowing into innovation-driven, impact-focused Ugandan startups.', 'icon' => 'coins', 'sort_order' => 5],
            ['title' => 'Regional Leadership', 'description' => "Descodes Uganda recognised as East Africa's foremost incubation ecosystem.", 'icon' => 'globe', 'sort_order' => 6],
        ]);

        $why = $page->sections()->updateOrCreate(['section_key' => 'why_partner'], [
            'section_type' => 'card_grid', 'sort_order' => 2, 'title' => 'Why Partner With Us',
        ]);
        $why->items()->delete();
        $why->items()->createMany([
            ['title' => 'Proven Incubation Model', 'description' => 'A tested, structured approach to startup support emphasising sustainability and enterprise-grade growth.', 'icon' => 'check', 'sort_order' => 1],
            ['title' => 'Scalable Impact', 'description' => 'A growing pipeline of investable, growth-ready startups generating real economic and social returns.', 'icon' => 'trend', 'sort_order' => 2],
            ['title' => 'Purpose-Driven Structure', 'description' => 'As a not-for-profit Company Limited by Guarantee, all resources are reinvested into mission.', 'icon' => 'purpose', 'sort_order' => 3],
            ['title' => 'Strong Ecosystem', 'description' => 'Strategic collaborations with private sector actors, DFIs, government & digital ecosystems.', 'icon' => 'network', 'sort_order' => 4],
            ['title' => 'Technology-Forward', 'description' => 'We merge business strategy with digital innovation to create lasting enterprise value.', 'icon' => 'tech', 'sort_order' => 5],
            ['title' => 'Commitment to Inclusion', 'description' => 'Dedicated programming for women entrepreneurs, youth-led ventures & underserved communities.', 'icon' => 'inclusion', 'sort_order' => 6],
        ]);
    }

    protected function seedContactPage(): void
    {
        $page = Page::updateOrCreate(
            ['slug' => 'contact'],
            [
                'title' => 'Contact Us',
                'meta_description' => 'Get in touch with Descodes Uganda Holdings.',
                'show_in_menu' => true, 'menu_order' => 5, 'is_published' => true, 'template' => 'contact',
            ]
        );

        $page->sections()->updateOrCreate(['section_key' => 'contact_intro'], [
            'section_type' => 'contact', 'sort_order' => 1,
            'title' => 'Get In Touch', 'subtitle' => 'We would love to hear from you',
            'content' => 'Kampala, Uganda | www.descodesuganda.org | info@descodesuganda.org',
        ]);
    }
}
