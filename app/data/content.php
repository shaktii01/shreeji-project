<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/helpers/database.php';
require_once dirname(__DIR__).'/helpers/cms.php';

function default_content(): array {
 return cms_defaults() + [
  'settings'=>[
   'booking_message'=>"Hello, I would like to book {service}.\nName: {name}\nPhone: {phone}\nDetails: {message}",'booking_fallback'=>'Please contact me to confirm a convenient time.','city'=>'Jhansi','region'=>'Uttar Pradesh','postal_code'=>'284003','country'=>'IN','structured_hours'=>'Mo-Su 09:00-20:00','site_name'=>'Shree Ji Enterprises','phone'=>'+917376098599','whatsapp'=>'917376098599','email'=>'','address'=>'Kamal Singh Colony, Khati Baba, Jhansi, Uttar Pradesh 284003','hours'=>'Every day, 9:00 AM – 8:00 PM','experience'=>'Since 2009','rating'=>'4.9 / 5','service_charge'=>'From ₹250','metric_label'=>'Products Available','meta_description'=>'RO repair, installation, AMC and water purifier sales in Jhansi. Trusted local service by Shree Ji Enterprises.','footer_note'=>'Serving Jhansi and Bundelkhand with care.','hero_badge'=>'Pure water · Healthy life · Jhansi','hero_kicker'=>'Jhansi Most Trusted Water Purifier Destination','hero_title'=>'Your trusted water purifier','hero_accent'=>'store in Jhansi.','hero_description'=>'Explore trusted water purifiers, genuine spare parts and dependable doorstep service for your home or business.','hero_cta'=>'Book a free demo','hero_phone_label'=>'SERVICE HELPLINE','hero_trust'=>['Genuine parts','RO & water solutions','Expert Service'],
   'page_services_eyebrow'=>'Services','page_services_title'=>'Water purifier care,','page_services_accent'=>'all in one place.','page_services_intro'=>'Installation, repair, maintenance and reliable support for homes and businesses across Jhansi.',
   'page_products_eyebrow'=>'Products & spares','page_products_title'=>'Find a better fit for','page_products_accent'=>'your water.','page_products_intro'=>'Explore dependable purifiers, genuine spares and water solutions. Ask us for a recommendation that suits your home.',
   'page_portfolio_eyebrow'=>'Our portfolio','page_portfolio_title'=>'The work behind','page_portfolio_accent'=>'every clear glass.','page_portfolio_intro'=>'Every installation and service visit deserves careful work. Explore a few moments from our team around Jhansi.',
   'page_testimonials_eyebrow'=>'Customer stories','page_testimonials_title'=>'Good words from','page_testimonials_accent'=>'our neighbours.','page_testimonials_intro'=>'Helpful advice, genuine parts and dependable doorstep service. Here is what customers in Jhansi have shared.',
   'brand_feature_eyebrow'=>'Brands we deal in','brand_feature_title'=>'RO Service & Sales for Major Brands','brand_feature_accent'=>'in Jhansi','brand_feature_intro'=>'Explore leading water purifier brands available through Shree Ji Enterprises, with installation, repair and maintenance support.','brand_feature_more'=>'And other major brands','brand_feature_disclaimer'=>'Shree Ji Enterprises is an independent service provider and is not an authorised service centre or dealer for the brands listed above, unless specifically authorised. All brand names and logos belong to their respective owners.',
   'why_eyebrow'=>'Why choose','why_accent'=>'Enterprises','why_intro'=>'Years of experience, a wide product range and reliable after-sales support — we provide complete water purification solutions for homes and businesses in Jhansi.','why_badge'=>'झाँसी में जल शुद्धिकरण का भरोसेमंद नाम','why_metric_1_label'=>'Years of Experience','why_metric_2_label'=>'Happy Customers','why_metric_3_label'=>'Services Done','why_benefit_1_title'=>'24/7 Customer Support','why_benefit_1_text'=>'कभी भी, तुरंत सहायता','why_benefit_2_title'=>'Lowest Rate Guarantee in Jhansi','why_benefit_2_text'=>'उच्च गुणवत्ता सेवा, किफायती दरों पर',
   'services_eyebrow'=>'Thoughtful care, from start to finish','services_title'=>'Your water purifier,','services_accent'=>'in good hands.','service_intro'=>'From installation and repairs to water testing and commercial RO plants, our local team is ready to help.',
   'catalog_eyebrow'=>'A better fit for your water','catalog_title'=>'Find your next','catalog_accent'=>'purifier.','catalog_intro'=>'Find a purifier for your water quality, family and budget. Ask our team for a personal recommendation.','catalog_empty'=>'No purifiers match this search.',
   'areas_eyebrow'=>'Local, dependable help','areas_title'=>'Serving homes across','areas_accent'=>'Jhansi.','areas_intro'=>'Our technicians cover neighbourhoods across the city and nearby communities. Ask us about a convenient visit.',
   'amc_eyebrow'=>'Good care, all year round','amc_title'=>'Less worry. More','amc_accent'=>'pure water.','amc_intro'=>'Choose a maintenance plan that suits your purifier and your routine.',
   'gallery_eyebrow'=>'A little local love','gallery_title'=>'Care delivered across','gallery_accent'=>'Jhansi.','gallery_intro'=>'Our team is out in the community every day.',
   'reviews_title'=>'Client Stories','reviews_intro'=>'झाँसी के सैकड़ों परिवारों ने हमें Google पर 5-स्टार दिए हैं।',
   'faq_eyebrow'=>'A few helpful answers','faq_title'=>'Good to know, before we visit.','faq_intro'=>'Need to know something else? Our team is just a call or message away.',
   'contact_eyebrow'=>'Let’s get your water sorted','contact_title'=>'Ready for a little peace of mind?','contact_intro'=>'Tell us what you need and our Jhansi team will help you find a convenient time for a visit.',
   'address_url'=>'','map_url'=>'','hero_images'=>['hero-kitchen-1.jpg','hero-kitchen-2.jpg','hero-kitchen-3.jpg'],'brands'=>['Blue Mount','Lexpure','OVONTRIX','Pureit','Kent','Aquaguard','Livpure','AO Smith','Blue Star','Aqua Grand+','Omega','Aquasafe']
  ],
  'page_details'=>[
   'services'=>['eyebrow'=>'Clear from the first call','title'=>'What to expect from','accent'=>'a service visit.','intro'=>'A simple process keeps your booking transparent and your purifier in good hands.','cards'=>[['title'=>'Tell us what is happening','text'=>'Call, message or use the booking form. Share your purifier brand and the issue you have noticed.'],['title'=>'Get a clear recommendation','text'=>'Our team checks the purifier and water needs, then explains the service and any parts required.'],['title'=>'Approve the work','text'=>'We confirm the quote before work begins and help you understand the care your purifier needs next.']],'cta_title'=>'Need help choosing the right service?','cta_text'=>'Tell us your purifier brand and what you need help with.','cta_label'=>'Book a visit'],
   'products'=>['eyebrow'=>'A confident choice starts with good advice','title'=>'Choose for your water,','accent'=>'not just the label.','intro'=>'Our team can help compare purifier types, capacity and upkeep before you decide.','cards'=>[['title'=>'Water source','text'=>'Borewell, tanker and municipal water can call for different treatment needs.'],['title'=>'Water quality','text'=>'A water check helps guide the right purification approach for your home or business.'],['title'=>'Daily use','text'=>'Consider household size, storage needs and how much water you use each day.'],['title'=>'Ongoing care','text'=>'Ask about filter availability, service support and routine maintenance before buying.']],'cta_title'=>'Want a recommendation before you buy?','cta_text'=>'We can help compare the products and water solutions in our catalog.','cta_label'=>'Ask our team'],
   'portfolio'=>['eyebrow'=>'Care in every detail','title'=>'How we approach','accent'=>'the work.','intro'=>'From first inspection to final checks, our focus is on a tidy installation and clear communication.','cards'=>[['title'=>'Understand the setup','text'=>'We review the purifier, available space, inlet and drainage before recommending the installation.'],['title'=>'Fit with care','text'=>'Connections and placement are checked so the system suits the kitchen or business space.'],['title'=>'Check and explain','text'=>'We run through the finished setup and explain basic operation and the next care steps.']],'cta_title'=>'Planning a new purifier setup?','cta_text'=>'Ask about installation, replacement or a commercial RO project.','cta_label'=>'Discuss your project'],
   'testimonials'=>['eyebrow'=>'The things customers notice','title'=>'Good service is built on','accent'=>'small details.','intro'=>'We aim to make every visit clear, considerate and easy to understand.','cards'=>[['title'=>'Honest recommendations','text'=>'Understand what your purifier needs and why before you decide on any repair or replacement.'],['title'=>'Respect for your home','text'=>'Careful work, clear communication and attention to your kitchen or business space.'],['title'=>'Support close to home','text'=>'A local Jhansi team for installation, repair, water testing and ongoing purifier care.']],'cta_title'=>'Ready to book your own visit?','cta_text'=>'Let our team know what you need and where you are in Jhansi.','cta_label'=>'Contact our team'],
   'contact'=>['eyebrow'=>'Reach us in the way that suits you','title'=>'Talk to a local','accent'=>'water care team.','intro'=>'Call for a quick question, message us on WhatsApp or send a booking request with the form above.','cards'=>[['title'=>'Call our team','text'=>'Speak with us about your purifier and service needs.','label'=>'Call now','url'=>'','action'=>'phone'],['title'=>'Message on WhatsApp','text'=>'Share your purifier brand, location and what you need.','label'=>'Start a conversation','url'=>'','action'=>'whatsapp'],['title'=>'Find our location','text'=>'Visit or get directions to our Jhansi location.','label'=>'Open directions','url'=>'','action'=>'map']]]
  ],
  'services'=>[
   ['title'=>'RO Installation','price'=>'From ₹350','description'=>'नया RO लगवाना है? हमसे संपर्क करें!','button'=>'Book Installation','image'=>'hero-kitchen-1.jpg','points'=>['Professional RO installation','Proper fitting & pipe connections','TDS check after installation']],
   ['title'=>'RO Repair & Servicing','price'=>'Starts ₹250','description'=>'क्या आपके घर का RO ठीक से काम नहीं कर रहा?','button'=>'Book a Service','image'=>'hero-kitchen-2.jpg','points'=>['Leakage & low water flow repair','Pump, motor & electrical issues','Servicing for major RO brands']],
   ['title'=>'Annual Maintenance (AMC)','price'=>'Custom plans','description'=>'अपने RO की सेहत का रखें खास ध्यान!','button'=>'Explore AMC Plans','image'=>'hero-kitchen-3.jpg','points'=>['Scheduled preventive servicing','Timely filter & membrane checks','Convenient annual maintenance plans']],
   ['title'=>'Filter & Membrane Replacement','price'=>'Request a quote','description'=>'RO के फ़िल्टर बदलवाने का समय आ गया है?','button'=>'Book Replacement','image'=>'hero-kitchen-2.jpg','points'=>['Genuine replacement filters','RO membrane replacement','Proper fitting & performance check']],
   ['title'=>'Water Testing','price'=>'Book a test','description'=>'आपके पानी की गुणवत्ता कितनी अच्छी है?','button'=>'Book Water Test','image'=>'hero-kitchen-1.jpg','points'=>['TDS level checking','Water quality guidance','Help choosing the right purifier']],
   ['title'=>'Commercial RO Solutions','price'=>'25, 50, 100 LPH','description'=>'Business के लिए चाहिए भरोसेमंद RO solution?','button'=>'Get a Commercial Quote','image'=>'hero-kitchen-3.jpg','points'=>['Commercial RO plants','25, 50 & 100 LPH options','Solutions for shops & businesses']],
   ['title'=>'Water Purifier Sales','price'=>'Request a quote','description'=>'घर के लिए सही RO चुनना हुआ आसान!','button'=>'Explore RO Models','image'=>'hero-kitchen-1.jpg','points'=>['Wide range of domestic RO models','Branded & assembled water purifiers','Options for every need and budget']]
  ],
  'products'=>[
   [
    'slug'=>'omega-pro-plus-luxury-edition-ro',
    'name'=>'Omega Pro+ Luxury Edition RO',
    'tag'=>'Featured',
    'type'=>'RO + UV + UF',
    'capacity'=>'8L storage',
    'price'=>'Request price',
    'image'=>'hero-kitchen-1.jpg',
    'images'=>['hero-kitchen-1.jpg','pureit-ultima-rock.jpg','hero-kitchen-2.jpg','hero-kitchen-3.jpg'],
    'warranty'=>'1 Year Warranty + Local Jhansi Service',
    'ideal_for'=>'Families of 3–6 members (Borewell & municipal water)',
    'summary'=>'Multi-stage RO + UV + UF purification with an 8-litre food-grade tank, designed for high-TDS borewell and tanker water.',
    'description'=>'Omega Pro+ Luxury Edition RO combines Reverse Osmosis, UV sterilisation, Ultra Filtration and a TDS controller in a sleek, compact cabinet. Ideal for modern kitchens in Jhansi dealing with hard borewell water or fluctuating municipal supply, it preserves essential minerals while removing dissolved impurities, bacteria and heavy metals.',
    'features'=>[
     'Multi-stage RO + UV + UF + TDS Control purification',
     '8L detachable food-grade storage tank with auto shut-off',
     'Handles high-TDS borewell, tanker and municipal water cleanly',
     'Smart LED tank-full & purification status indicators',
     'Food-grade push-fit fittings with zero-leakage installation',
     'Backed by doorstep service and genuine spare parts in Jhansi'
    ],
    'specs'=>[
     'Purification Technology'=>'RO + UV + UF + TDS Controller',
     'Storage Capacity'=>'8 Litres (Food-grade ABS)',
     'Max Input TDS'=>'Up to 2000 ppm',
     'Mounting Type'=>'Wall-mounted / Countertop',
     'Power Rating'=>'24V DC Booster Pump (Low energy)',
     'Warranty & Support'=>'1 Year Comprehensive + Local AMC'
    ]
   ],
   [
    'slug'=>'blue-mount-premium-silver-shakti-alkaline-ro',
    'name'=>'Blue Mount Premium Silver Shakti Alkaline RO',
    'tag'=>'Popular choice',
    'type'=>'RO + UV + Alkaline',
    'capacity'=>'12L storage',
    'price'=>'Request price',
    'image'=>'hero-kitchen-2.jpg',
    'images'=>['hero-kitchen-2.jpg','hero-kitchen-1.jpg','pureit-ultima-rock.jpg','hero-kitchen-3.jpg'],
    'warranty'=>'1 Year Warranty + Alkaline Cartridge Care',
    'ideal_for'=>'Health-conscious households seeking balanced pH water',
    'summary'=>'Alkaline RO + UV purification that balances pH levels and enriches water with essential minerals like calcium and magnesium.',
    'description'=>'Blue Mount Premium Silver Shakti Alkaline RO delivers safe, great-tasting alkaline drinking water for daily family hydration. Its dedicated alkaline mineral stage raises water pH to a balanced 7.5–8.5 range after RO membrane filtration, making it a popular choice across Jhansi homes using hard groundwater.',
    'features'=>[
     'RO + UV + Alkaline Mineral enrichment for balanced pH',
     'Silver-impregnated post-carbon filter for crisp, fresh taste',
     'High-recovery RO membrane engineered for Indian TDS levels',
     '12L hygienic storage with easy-clean tank design',
     'Auto-flushing mechanism extends RO membrane lifespan',
     'Full installation and routine filter care in Jhansi'
    ],
    'specs'=>[
     'Purification Technology'=>'RO + UV + Alkaline + Mineral',
     'Storage Capacity'=>'12 Litres',
     'Output pH Range'=>'7.5 – 8.5 (Alkaline balanced)',
     'Max Input TDS'=>'Up to 2000 ppm',
     'Mounting Type'=>'Wall-mounted',
     'Warranty & Support'=>'1 Year Warranty + Jhansi Doorstep Care'
    ]
   ],
   [
    'slug'=>'aquaguard-sure-delight-nxt',
    'name'=>'Aquaguard SURE Delight NXT',
    'tag'=>'Trusted brand',
    'type'=>'RO + UV',
    'capacity'=>'6L storage',
    'price'=>'Request price',
    'image'=>'hero-kitchen-3.jpg',
    'images'=>['hero-kitchen-3.jpg','hero-kitchen-1.jpg','pureit-ultima-rock.jpg','hero-kitchen-2.jpg'],
    'warranty'=>'Brand Warranty + Local Installation Support',
    'ideal_for'=>'Compact kitchens & nuclear families',
    'summary'=>'Compact, dependable RO + UV purifier with Taste Adjuster for sweet-tasting water across varied water sources.',
    'description'=>'Aquaguard SURE Delight NXT brings trusted everyday purification in a space-saving body. Built with an active Taste Adjuster (MTDS) and dual RO + UV protection, it adapts easily whether your home receives municipal tap water, tanker water or borewell supply.',
    'features'=>[
     'Dual RO + UV protection against dissolved salts, viruses and bacteria',
     'Taste Adjuster (MTDS) keeps water sweet across water sources',
     'Compact, sleek design fits effortlessly in modular kitchens',
     'Energy-saving auto power shut-off once the tank fills',
     '6L food-grade tank suitable for daily family use',
     'Quick installation, TDS check and AMC plans available locally'
    ],
    'specs'=>[
     'Purification Technology'=>'RO + UV + Taste Adjuster (MTDS)',
     'Storage Capacity'=>'6 Litres',
     'Max Input TDS'=>'Up to 2000 ppm',
     'Mounting Type'=>'Wall-mounted / Countertop',
     'Indicator'=>'LED power & tank-full status',
     'Warranty & Support'=>'1 Year Standard + Local Service'
    ]
   ],
   [
    'slug'=>'aqua-vg-flo-commercial-ro-plant-25-lph',
    'name'=>'Aqua VG Flo Commercial RO Plant 25 LPH',
    'tag'=>'Commercial',
    'type'=>'Commercial RO',
    'capacity'=>'25 LPH',
    'price'=>'Request price',
    'image'=>'hero-kitchen-1.jpg',
    'images'=>['hero-kitchen-1.jpg','hero-kitchen-3.jpg','hero-kitchen-2.jpg'],
    'warranty'=>'1 Year Plant Warranty + Commercial AMC',
    'ideal_for'=>'Offices, clinics, schools, cafes & coaching centres',
    'summary'=>'Heavy-duty 25 litres/hour commercial RO system built for continuous purified water output in workplaces and shops.',
    'description'=>'Aqua VG Flo Commercial RO Plant (25 LPH) is engineered for high daily demand in offices, restaurants, clinics and educational institutes across Jhansi. Featuring heavy-duty booster pumps, twin commercial membranes and a rugged skid frame, it pairs effortlessly with water coolers and storage tanks.',
    'features'=>[
     '25 Litres Per Hour continuous purified water output',
     'Heavy-duty commercial booster pumps for steady pressure',
     'Twin high-rejection RO membranes with pre-sediment & carbon stages',
     'Powder-coated / stainless skid frame for durable workplace mounting',
     'Compatible with water coolers, dispensers and overhead tanks',
     'Priority commercial AMC and spare support across Bundelkhand'
    ],
    'specs'=>[
     'Purification Output'=>'25 LPH (Litres Per Hour)',
     'Purification Stages'=>'Sediment + Carbon + Dual Commercial RO',
     'Recommended Duty Cycle'=>'Up to 200–250 Litres/Day',
     'Frame Construction'=>'Heavy-duty powder-coated skid',
     'Input Water TDS'=>'Up to 2500 ppm',
     'Warranty & Support'=>'1 Year + Commercial Maintenance Plans'
    ]
   ],
   [
    'slug'=>'org-water-softener',
    'name'=>'ORG Water Softener',
    'tag'=>'Water solution',
    'type'=>'Water softener',
    'capacity'=>'Home & business',
    'price'=>'Request price',
    'image'=>'hero-kitchen-2.jpg',
    'images'=>['hero-kitchen-2.jpg','pureit-ultima-rock.jpg','hero-kitchen-1.jpg'],
    'warranty'=>'1 Year Resin & Valve Support',
    'ideal_for'=>'Whole-house bathrooms, geysers, washing machines & borewell lines',
    'summary'=>'Ion-exchange water softener that removes hard calcium & magnesium scaling to protect skin, hair, pipes and appliances.',
    'description'=>'ORG Water Softener tackles hard borewell water across Jhansi before it reaches your bathrooms, geysers, faucets and washing machines. Using high-capacity ion-exchange resin, it converts hard scale-forming minerals into soft water, preventing white deposits on tiles and extending appliance life.',
    'features'=>[
     'Reduces water hardness to prevent white scaling on taps and tiles',
     'Protects geysers, washing machines, RO membranes and plumbing',
     'Gentler on hair and skin during daily bathing',
     'Easy salt-regeneration cycle with durable multi-port valve',
     'Available in compact bathroom and whole-house capacities',
     'Site assessment and plumbing installation in Jhansi'
    ],
    'specs'=>[
     'Technology'=>'Ion-Exchange Resin Softening',
     'Application'=>'Bathroom, Washing Machine & Whole-Home Line',
     'Regeneration'=>'Food-grade salt / brine cycle',
     'Valve Type'=>'Manual / Semi-auto multi-port valve',
     'Sizing Options'=>'Compact single-point & whole-house tanks',
     'Warranty & Support'=>'1 Year + Local Recharge Service'
    ]
   ],
   [
    'slug'=>'orvino-bw-4040-ro-membrane',
    'name'=>'Orvino BW-4040 RO Membrane',
    'tag'=>'Genuine spare',
    'type'=>'RO membrane',
    'capacity'=>'Commercial',
    'price'=>'Request price',
    'image'=>'hero-kitchen-3.jpg',
    'images'=>['hero-kitchen-3.jpg','hero-kitchen-1.jpg','hero-kitchen-2.jpg'],
    'warranty'=>'Genuine Spare Assurance + Installation Check',
    'ideal_for'=>'250–1000 LPH Commercial RO plants & industrial systems',
    'summary'=>'High-rejection 4040 brackish water RO membrane element for commercial RO plants requiring consistent TDS reduction.',
    'description'=>'Orvino BW-4040 is a genuine commercial-grade brackish water reverse osmosis membrane element designed for 4-inch pressure vessels. Built for reliable salt rejection and steady permeate flow even on high-TDS Bundelkhand borewell feedwater, it keeps commercial plants running efficiently.',
    'features'=>[
     'High salt-rejection polyamide thin-film composite membrane',
     'Standard 4" × 40" commercial vessel fitment (BW-4040)',
     'Stable permeate flow under brackish & high-TDS feedwater',
     'Chemical-resistant construction for longer cleaning cycles',
     'Tested for genuine quality before technician dispatch',
     'On-site membrane replacement and plant pressure check available'
    ],
    'specs'=>[
     'Model / Size'=>'BW-4040 (4" × 40" Standard Vessel)',
     'Membrane Type'=>'Thin-Film Composite Brackish Water RO',
     'Salt Rejection'=>'Up to 99% (nominal)',
     'Application'=>'250 LPH – 1000+ LPH Commercial Plants',
     'Feed Water'=>'Brackish & high-TDS borewell supply',
     'Service Support'=>'On-site fitment & TDS verification in Jhansi'
    ]
   ]
  ],
  'plans'=>[
   ['name'=>'Essential Care','price'=>'₹1,499','period'=>'/ year','description'=>'For dependable routine upkeep.','features'=>['3 preventive services','Priority service booking','Filter health check'],'featured'=>false],
   ['name'=>'Complete Care','price'=>'₹2,499','period'=>'/ year','description'=>'Extra peace of mind for your home.','features'=>['4 preventive services','Zero labour charges','Priority breakdown support','10% off on spare parts'],'featured'=>true],
   ['name'=>'Business Care','price'=>'Custom','period'=>' plans','description'=>'Flexible support for offices and shops.','features'=>['Plan tailored to usage','Scheduled service visits','Dedicated support contact'],'featured'=>false]
  ],
  'gallery'=>[['label'=>'RO installation','area'=>'Civil Lines','image'=>'hero-kitchen-1.jpg'],['label'=>'Purifier service','area'=>'Sipri Bazar','image'=>'hero-kitchen-2.jpg'],['label'=>'New purifier setup','area'=>'Sadar Bazar','image'=>'hero-kitchen-3.jpg'],['label'=>'Filter replacement','area'=>'Cantt Area','image'=>'hero-kitchen-2.jpg']],
  'reviews'=>[
   ['name'=>'Priya Tiwari','area'=>'Nagra Road, Jhansi','time'=>'1 month ago','text'=>'नया Aquaguard purifier इन्हीं से लिया — best price मिला और free installation भी। Highly recommended!'],
   ['name'=>'Vikas Singh','area'=>'Cantt Area, Jhansi','time'=>'2 months ago','text'=>'Office के लिए commercial RO plant लगवाया — water testing से installation तक सब एक ही जगह। Top class service!'],
   ['name'=>'Neha Agrawal','area'=>'Sipri Bazar, Jhansi','time'=>'3 weeks ago','text'=>'Same day service और genuine parts. Technician very polite and skilled. Shree Ji Enterprises का काम top class है।'],
   ['name'=>'Ankit Rai','area'=>'Khati Baba, Jhansi','time'=>'1 month ago','text'=>'Very honest advice and reasonable prices. They changed only the filters that needed replacing and checked TDS properly.'],
   ['name'=>'Sunita Sharma','area'=>'Civil Lines, Jhansi','time'=>'2 months ago','text'=>'AMC service is always on time and the team is very helpful. Pure drinking water tension is completely sorted.'],
   ['name'=>'Rajesh Gupta','area'=>'Medical College Road, Jhansi','time'=>'3 weeks ago','text'=>'Borewell water ke liye RO + Alkaline purifier lagwaya, taste bilkul meetha aur natural ho gaya. Prompt local support!']
  ],
  'faqs'=>[['question'=>'How much does an RO service visit cost in Jhansi?','answer'=>'Standard inspection and visit charges start at ₹250. If a part or filter needs replacement, we share a clear quote before any work.'],['question'=>'Do you install a purifier I bought online?','answer'=>'Yes. We install new purifiers from online or local stores for most major brands. Standard installation starts at ₹350.'],['question'=>'How often should RO filters be replaced?','answer'=>'Filter timing depends on water quality and usage; a TDS check helps determine it.'],['question'=>'Which water purifier brands do you service?','answer'=>'We service Kent, Aquaguard, Pureit, Havells, Livpure, AO Smith, Blue Star and other popular brands.'],['question'=>'Do you provide commercial RO plants?','answer'=>'Yes. We help businesses choose, install and maintain commercial RO systems suited to their capacity needs.']],
  'areas'=>['Civil Lines','Sipri Bazar','Nagra','Sadar Bazar','Cantt Area','Medical College Road','Bundelkhand University','Gwalior Road','Kanpur Road','Shivaji Nagar','Premnagar','Babina']
 ];
}
/** Merge objects with defaults while preserving intentionally empty and reordered lists. */
function merge_content(array $defaults, array $saved): array {
 foreach($saved as $key=>$value) {
  if(is_array($value) && isset($defaults[$key]) && is_array($defaults[$key]) && !array_is_list($defaults[$key]) && !array_is_list($value)) $defaults[$key]=merge_content($defaults[$key],$value);
  else $defaults[$key]=$value;
 }
 return $defaults;
}
function hydrate_content(array $saved): array {
  $defaults=default_content();
  $merged=merge_content($defaults,$saved);
  if(array_key_exists('area_profiles',$saved)) $merged['area_profiles']=$saved['area_profiles'];
  foreach(['services','products','plans','gallery','reviews','faqs'] as $collection) {
   $sample=$defaults[$collection][0];
   foreach($merged[$collection] as &$item) {
    foreach($sample as $key=>$value) if(!array_key_exists($key,$item)) $item[$key]=is_array($value)?[]:(is_bool($value)?false:'');
   }
   unset($item);
  }
  foreach($merged['page_details']['contact']['cards'] as $i=>&$card) if(!isset($card['url'])) $card['url']=$defaults['page_details']['contact']['cards'][$i]['url']??'/contact';
  unset($card);
  foreach($merged['page_details']['contact']['cards'] as $i=>&$card) if(!isset($card['action'])) $card['action']=$defaults['page_details']['contact']['cards'][$i]['action']??'phone';
  unset($card);
  return $merged;
}
function site_content(): array {
 try { return hydrate_content(db_document('content')??[]); }
 catch(Throwable $error) { database_unavailable($error); }
}
function save_content(array $content): bool { return db_save_document('content',$content); }

/** Apply edits to the latest site document while holding its database lock. */
function update_site_content(callable $change): void {
    db()->beginTransaction();
    try {
        db()->prepare('INSERT IGNORE INTO site_documents (document_key,payload) VALUES (?,?)')->execute(['content','{}']);
        $query=db()->prepare('SELECT payload FROM site_documents WHERE document_key=? FOR UPDATE');
        $query->execute(['content']);
        $latest=hydrate_content(json_decode($query->fetchColumn(),true,512,JSON_THROW_ON_ERROR));
        save_content($change($latest));
        db()->commit();
    } catch(Throwable $error) {
        db()->rollBack();
        throw $error;
    }
}
$content=site_content();
$cmsPage=basename((string)(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS,1)[0]['file']??($_SERVER['SCRIPT_FILENAME']??'')),'.php');
if($cmsPage==='index') $cmsPage='home';
$settings=$content['settings'];
$services=$content['services']; $products=$content['products']; $plans=$content['plans'];
$gallery=$content['gallery']; $reviews=$content['reviews']; $faqs=$content['faqs']; $areas=$content['areas'];
 if (basename((string)($_SERVER['SCRIPT_FILENAME']??''))!=='admin.php' && PHP_SAPI!=='cli') ob_start('cms_render_layout');
