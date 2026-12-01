<?php
const PRODUCT_LIMIT = 100;
const PRODUCT_IMAGE_LIMIT = 3;

function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function wa(string $message = ''): string { global $settings; $number=preg_replace('/\D+/', '', (string)($settings['whatsapp'] ?? '917376098599')); return $number!=='' ? 'https://wa.me/' . $number . ($message !== '' ? '?text=' . rawurlencode($message) : '') : site_phone_url(); }
function site_phone(): string { global $settings; return (string)($settings['phone'] ?? '+917376098599'); }
function site_phone_url(): string { return 'tel:'.preg_replace('/[^0-9+]/','',site_phone()); }

function valid_contact_web_url(string $url): bool {
    return filter_var($url,FILTER_VALIDATE_URL)!==false && preg_match('~^https?://~i',$url)
        && parse_url($url,PHP_URL_USER)===null && parse_url($url,PHP_URL_PASS)===null;
}

function site_map_url(): string {
    global $settings;
    $link=$settings['map_url']??'';
    return valid_contact_web_url($link)?$link:'https://maps.google.com/?q='.rawurlencode($settings['address']??'');
}

function site_social_links(): array {
    global $settings;
    $links=[];
    foreach(['Facebook'=>'facebook_url','Instagram'=>'instagram_url'] as $label=>$key) {
        $url=$settings[$key]??'';
        if(valid_contact_web_url($url)) $links[$label]=$url;
    }
    return $links;
}
function split_list(string $text): array { return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $text) ?: []), static fn($v)=>$v!=='')); }
function admin_config_path(): string { return dirname(__DIR__).'/data/admin.json'; }

/** Resolve a product or section image filename/URL to a public URL. */
function asset_image_url(string $image): string {
 $image=trim($image);
 if($image==='') return '/assets/images/hero-kitchen-1.jpg';
 if(str_starts_with($image,'uploads/')) return '/assets/uploads.php?file='.rawurlencode(basename($image));
 if(str_starts_with($image,'http://') || str_starts_with($image,'https://') || str_starts_with($image,'/')) return $image;
 return '/assets/images/'.$image;
}

/** Generate a stable URL slug for a catalog product. */
function product_slug(array $product, int $index = 0): string {
 $raw=(string)($product['slug'] ?? $product['name'] ?? ('product-'.($index+1)));
 $slug=strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $raw), '-'));
 return $slug!=='' ? $slug : 'product-'.($index+1);
}

/** Build the product details page URL for a product. */
function product_url(array $product, int $index = 0): string {
 return '/product?slug='.rawurlencode(product_slug($product, $index));
}

/** Return the deduplicated gallery image list for a product. */
function product_images(array $product): array {
 $list=[];
 $primary=trim((string)($product['image'] ?? ''));
 if($primary!=='') $list[]=$primary;
 $extra=$product['images'] ?? [];
 if(is_string($extra)) $extra=split_list($extra);
 if(is_array($extra)) {
  foreach($extra as $img) {
   $img=trim((string)$img);
   if($img!=='' && !in_array($img, $list, true)) $list[]=$img;
  }
 }
 if(!$list) $list[]='hero-kitchen-1.jpg';
 return array_slice($list, 0, PRODUCT_IMAGE_LIMIT);
}

/** Parse Key: Value lines into an associative specification map. */
function parse_specs($specs): array {
 if(is_array($specs)) {
  $out=[];
  foreach($specs as $k=>$v) {
   if(is_int($k) && is_string($v) && str_contains($v, ':')) {
    [$sk,$sv]=array_map('trim', explode(':', $v, 2));
    if($sk!=='' && $sv!=='') $out[$sk]=$sv;
   } elseif(is_string($k) && trim($k)!=='' && trim((string)$v)!=='') {
    $out[trim($k)]=trim((string)$v);
   }
  }
  return $out;
 }
 if(is_string($specs)) return parse_specs(split_list($specs));
 return [];
}

/** Return normalized full-page details for a product with sensible defaults. */
function product_details(array $product, int $index = 0): array {
 $name=(string)($product['name'] ?? 'Water Purifier');
 $type=(string)($product['type'] ?? 'RO Purifier');
 $capacity=(string)($product['capacity'] ?? 'Standard capacity');
 $price=(string)($product['price'] ?? 'Request price');
 $tag=(string)($product['tag'] ?? 'Popular');
 $warranty=trim((string)($product['warranty'] ?? '')) ?: '1 Year Warranty & Local Service Support';
 $idealFor=trim((string)($product['ideal_for'] ?? '')) ?: 'Homes, kitchens, offices and shops in Jhansi';
 $summary=trim((string)($product['summary'] ?? '')) ?: ($name.' delivers reliable '.$type.' purification engineered for Indian water conditions with genuine spare-part support in Jhansi.');
 $description=trim((string)($product['description'] ?? '')) ?: ($summary.' Built for steady daily output and low-maintenance performance, our local technicians handle water TDS testing, neat installation and scheduled filter care across Jhansi.');
 $features=$product['features'] ?? [];
 if(is_string($features)) $features=split_list($features);
 if(!is_array($features) || !$features) {
  $features=[
   'Multi-stage '.$type.' purification for clear, great-tasting drinking water',
   'Configured for borewell, tanker and municipal supply in Jhansi',
   'Pre-installation TDS check and neat piping setup by local technicians',
   'Genuine replacement filters, membranes and AMC care readily available'
  ];
 }
 $specs=parse_specs($product['specs'] ?? []);
 if(!$specs) {
  $specs=[
   'Purification Type'=>$type,
   'Capacity / Size'=>$capacity,
   'Ideal For'=>$idealFor,
   'Water Source'=>'Borewell, Tanker & Municipal',
   'Warranty & Support'=>$warranty,
   'Installation'=>'Doorstep setup in Jhansi'
  ];
 }
 return [
  'slug'=>product_slug($product, $index),
  'name'=>$name,
  'tag'=>$tag,
  'type'=>$type,
  'capacity'=>$capacity,
  'price'=>$price,
  'warranty'=>$warranty,
  'ideal_for'=>$idealFor,
  'summary'=>$summary,
  'description'=>$description,
  'images'=>product_images($product),
  'features'=>array_values($features),
  'specs'=>$specs
 ];
}

/** Find [index, product] in the catalog by slug (or numeric index). */
function find_product_by_slug(array $products, string $slug): ?array {
 $slug=trim($slug);
 if($slug==='') return null;
 foreach($products as $i=>$p) {
  if(product_slug($p, (int)$i)===$slug) return [(int)$i, $p];
 }
 if(ctype_digit($slug) && isset($products[(int)$slug])) {
  $idx=(int)$slug;
  return [$idx, $products[$idx]];
 }
 return null;
}

/** Generate a URL-safe slug for a Jhansi service area. */
function area_slug(string $area): string {
 $slug=strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $area), '-'));
 return $slug!=='' ? $slug : 'area-'.substr(hash('sha256',trim($area)),0,16);
}

/** Build the SEO landing page URL for a service area. */
function area_url(string $area): string {
 return '/service-area?area='.rawurlencode(area_slug($area));
}

/** Find matching area name from configured areas by slug. */
function find_area_by_slug(array $areas, string $slug): ?string {
 $slug=strtolower(trim($slug));
 if($slug==='') return null;
 foreach($areas as $area) {
  if(area_slug((string)$area)===$slug) return (string)$area;
 }
 return null;
}

/** Return genuine reviews that explicitly belong to the given Jhansi locality. */
function area_reviews(array $reviews, string $area): array {
 $areaLower=strtolower(trim($area));
 if($areaLower==='') return [];
 $matched=[];
 foreach($reviews as $r) {
  $reviewArea=strtolower((string)($r['area'] ?? ''));
  if($reviewArea!=='' && str_contains($reviewArea, $areaLower)) {
   $matched[]=$r;
  }
 }
 return $matched;
}

function review_initial(string $name): string {
 preg_match('/^\X/u',trim($name),$match);
 return strtoupper($match[0]??'C');
}

function review_rating(array $review): int {
 return max(0,min(5,(int)($review['stars']??5)));
}

/** Return locally tailored SEO copy, water profile, landmarks and unique FAQs for each Jhansi area. */
function default_area_profiles(): array {
 $profiles=[
  'civil-lines'=>[
   'water_source'=>'Mixed municipal supply & residential borewell lines',
   'tds_range'=>'350 – 1,100 ppm',
   'recommended'=>'RO + UV + UF or RO + UV + Alkaline Purifier',
   'response_time'=>'Same-day visit (30–60 mins)',
   'nearby'=>'Kachahari Chauraha, Elite Chauraha, Jeevan Shah & Officer Enclaves',
   'related_slugs'=>['sadar-bazar','cantt-area','sipri-bazar','medical-college-road'],
   'intro'=>'Homes, bungalows, clinics and offices across Civil Lines depend on clean, great-tasting drinking water despite seasonal municipal and borewell TDS shifts. Our technicians reach Civil Lines quickly for new RO sales, neat under-sink or wall-mounted installations, and genuine filter replacements.',
   'repair_note'=>'Prompt diagnosis for low water flow, booster pump vibration, float valve leaks and TDS spikes across Civil Lines homes and offices.',
   'install_note'=>'Clean wall-mounted or concealed under-sink RO piping tailored for modular kitchens in Civil Lines bungalows and apartments.',
   'maintenance_note'=>'Scheduled 3- to 4-visit AMC care with sediment, carbon and membrane checks before seasonal water hardness changes.',
   'faqs'=>[
    ['q'=>'Do you offer under-sink RO installation in Civil Lines, Jhansi?','a'=>'Yes. Many modular kitchens in Civil Lines prefer under-sink or compact wall-mounted RO setups. Our technician inspects inlet pressure, drain routing and power socket placement before neat installation starting at ₹350.'],
    ['q'=>'How quickly can you attend an RO breakdown near Kachahari or Elite Chauraha?','a'=>'Civil Lines is within a quick dispatch radius from our Khati Baba base, so same-day technician visits are usually completed within 30 to 60 minutes during working hours (9:00 AM – 8:00 PM).'],
    ['q'=>'Which purifier technology works best for Civil Lines mixed water supply?','a'=>'Because Civil Lines homes often switch between municipal tap water and borewell water, an RO + UV + UF purifier with a TDS controller keeps output water mineral-balanced and pleasant in taste.'],
    ['q'=>'Can you service branded purifiers like Kent, Aquaguard or AO Smith in Civil Lines?','a'=>'Yes. Our technicians service all major domestic and office purifiers in Civil Lines using genuine compatible cartridges and share a clear quote before replacing any part.']
   ]
  ],
  'sipri-bazar'=>[
   'water_source'=>'Borewell, tanker & city pipeline supply',
   'tds_range'=>'500 – 1,400 ppm',
   'recommended'=>'High-recovery RO + UV + Mineral Purifier',
   'response_time'=>'Same-day doorstep visit',
   'nearby'=>'Sipri Market, Nandanpura, Christian Colony & Railway Colony',
   'related_slugs'=>['nagra','civil-lines','sadar-bazar','gwalior-road'],
   'intro'=>'From busy households near Sipri Market to shops and clinics across Nandanpura, hard borewell water often causes scale buildup and membrane choking. Shree Ji Enterprises provides genuine RO purifiers, quick repair visits, and periodic AMC care across Sipri Bazar.',
   'repair_note'=>'Fast membrane descaling, choked sediment filter replacement, SMPS power fixes and storage tank sanitisation for Sipri Bazar homes.',
   'install_note'=>'Same-day new purifier setup and relocation re-installation when shifting homes across Sipri Bazar, Nandanpura and Christian Colony.',
   'maintenance_note'=>'Preventive AMC plans protect booster pumps and RO membranes against high borewell hardness common in Sipri Bazar.',
   'faqs'=>[
    ['q'=>'Why does my RO water flow slow down frequently in Sipri Bazar?','a'=>'Borewell and tanker water in Sipri Bazar carries higher dissolved salts and fine sediment that clog pre-filters and RO membranes early. Timely pre-filter changes every 4–6 months keep water flow strong.'],
    ['q'=>'Do you sell and install new RO purifiers in Nandanpura and Sipri Market?','a'=>'Yes. We bring multiple domestic RO + UV and Alkaline purifier options, test your kitchen water TDS first, and complete wall-mounted installation the same day.'],
    ['q'=>'What is the technician visit charge in Sipri Bazar, Jhansi?','a'=>'Routine inspection and servicing visits in Sipri Bazar start at ₹250. Replacement filters or spare parts are quoted transparently before any work begins.']
   ]
  ],
  'nagra'=>[
   'water_source'=>'Borewell & locality water supply',
   'tds_range'=>'600 – 1,500+ ppm',
   'recommended'=>'RO + UV + TDS Controller Purifier',
   'response_time'=>'Same-day visit across Nagra',
   'nearby'=>'Nagra Market, Prem Ganj, Railway Workshop Road & Pullia No. 9',
   'related_slugs'=>['premnagar','sipri-bazar','babina','cantt-area'],
   'intro'=>'Households across Nagra frequently deal with high-TDS groundwater that affects taste and purifier membrane life. Our team visits Nagra daily with TDS meters, genuine high-rejection membranes, and domestic RO models suited to local water hardness.',
   'repair_note'=>'High-rejection RO membrane replacement, pump pressure tuning and bitter-taste resolution for high-TDS borewell water in Nagra.',
   'install_note'=>'Heavy-duty pre-filter housing setup alongside domestic RO installation to extend membrane lifespan in Nagra homes.',
   'maintenance_note'=>'Custom filter schedules and annual AMC plans designed around Nagra’s 600–1,500+ ppm groundwater conditions.',
   'faqs'=>[
    ['q'=>'Which RO membrane is suitable for high-TDS borewell water in Nagra?','a'=>'For Nagra’s 600–1,500+ ppm groundwater, we recommend genuine high-rejection RO membranes paired with a spun pre-filter and TDS controller so output TDS stays in a safe, palatable range.'],
    ['q'=>'Why does purified water still taste salty or bitter in Nagra?','a'=>'A worn-out RO membrane, faulty TDS adjuster, or damaged O-ring lets high-TDS feedwater mix with pure water. Our Nagra technician checks input and output TDS on-site to pinpoint the exact cause.'],
    ['q'=>'Do you cover Prem Ganj and Railway Workshop Road near Nagra?','a'=>'Yes, our technicians cover Nagra Market, Prem Ganj, Pullia No. 9 and Railway Workshop Road every day from 9:00 AM to 8:00 PM.']
   ]
  ],
  'sadar-bazar'=>[
   'water_source'=>'Cantonment board & borewell supply',
   'tds_range'=>'300 – 1,000 ppm',
   'recommended'=>'RO + UV + Alkaline / Commercial RO',
   'response_time'=>'Same-day visit (30–60 mins)',
   'nearby'=>'Sadar Market, Bada Bazar, Rani Laxmi Bai Park & Cantt Border',
   'related_slugs'=>['cantt-area','civil-lines','sipri-bazar','shivaji-nagar'],
   'intro'=>'Serving homes, showrooms, cafes and clinics in Sadar Bazar with genuine Aquaguard, Kent, Blue Mount, Omega and commercial RO systems. We test your water TDS first and recommend the exact filtration setup without unnecessary upselling.',
   'repair_note'=>'Quick service visits for Sadar Bazar residences, retail showrooms and cafes experiencing leakage, foul odour or UV lamp alerts.',
   'install_note'=>'Neat domestic purifier and under-counter commercial cooler-RO installations across Sadar Market and Bada Bazar.',
   'maintenance_note'=>'Hassle-free annual maintenance contracts for both family kitchens and busy shop counters in Sadar Bazar.',
   'faqs'=>[
    ['q'=>'Do you provide RO service for shops and cafes in Sadar Bazar, Jhansi?','a'=>'Yes. Alongside domestic purifiers, we maintain 25 LPH and 50 LPH commercial RO systems and water coolers for showrooms, offices and eateries in Sadar Bazar.'],
    ['q'=>'Can you check whether my old RO only needs filter service instead of a new machine?','a'=>'Absolutely. We inspect your existing purifier’s pump pressure, membrane TDS rejection and electricals first, and give honest advice on whether a repair or upgrade makes better sense.'],
    ['q'=>'How do I book an evening service visit in Sadar Bazar?','a'=>'Call +91 73760 98599 or message us on WhatsApp — we operate daily until 8:00 PM to fit shop and family schedules.']
   ]
  ],
  'cantt-area'=>[
   'water_source'=>'Cantonment supply & deep borewells',
   'tds_range'=>'300 – 950 ppm',
   'recommended'=>'RO + UV + UF Domestic Purifier',
   'response_time'=>'Priority doorstep visit',
   'nearby'=>'Jhansi Cantt, Army Lines, Station Road & Sadar Enclave',
   'related_slugs'=>['sadar-bazar','civil-lines','nagra','bundelkhand-university'],
   'intro'=>'Dedicated RO purifier installation, shifting/re-installation, and annual maintenance for families and establishments in Cantt Area, Jhansi. Our technicians handle neat piping, booster pump checks, and genuine cartridge replacements.',
   'repair_note'=>'Thorough fault finding for auto-shutoff valves, UV chokes, low tank fill rates and filter replacements in Cantt residences.',
   'install_note'=>'Transfer-friendly RO uninstallation and re-installation service with fresh food-grade tubing and leakage testing.',
   'maintenance_note'=>'Reliable scheduled checkups and genuine multi-brand spares so defence and residential households stay worry-free.',
   'faqs'=>[
    ['q'=>'Do you uninstall and reinstall RO purifiers when shifting quarters in Cantt Area?','a'=>'Yes. We carefully pack, unmount and reinstall your RO purifier at your new quarter or home in Cantt Area, replacing worn pipes and testing TDS afterward.'],
    ['q'=>'Do you stock spare parts for Purifiers bought online or in other cities?','a'=>'Yes. We install and service Aquaguard, Kent, Pureit, Livpure, AO Smith and Blue Star purifiers purchased online or brought from another city.'],
    ['q'=>'What is included in a routine RO service visit in Cantt Area?','a'=>'Every visit covers pre-filter cleaning/replacement as needed, tank cleaning, tubing and leakage checks, booster pressure inspection, and raw vs. purified TDS verification.']
   ]
  ],
  'medical-college-road'=>[
   'water_source'=>'Borewell & apartment overhead tanks',
   'tds_range'=>'550 – 1,450 ppm',
   'recommended'=>'RO + UV + Alkaline & 25 LPH Commercial RO',
   'response_time'=>'Same-day visit',
   'nearby'=>'MLB Medical College, Kanpur Road Crossing, Hostels & Nursing Homes',
   'related_slugs'=>['bundelkhand-university','kanpur-road','shivaji-nagar','civil-lines'],
   'intro'=>'Apartments, clinics, diagnostic labs and student hostels along Medical College Road depend on uninterrupted purified water. We supply both domestic RO purifiers and 25–50 LPH commercial RO plants with dependable maintenance support.',
   'repair_note'=>'Priority breakdown support for clinics, nursing homes, hostels and apartments facing sudden RO shutdowns on Medical College Road.',
   'install_note'=>'Both compact apartment kitchen RO setups and multi-tap commercial RO plants connected to hostel water coolers.',
   'maintenance_note'=>'High-usage commercial AMC and timely membrane/cartridge schedules tailored for medical establishments and PGs.',
   'faqs'=>[
    ['q'=>'Do you supply and maintain 25 LPH / 50 LPH RO plants for hostels near MLB Medical College?','a'=>'Yes. We install and maintain commercial RO plants (25, 50 and 100 LPH) paired with stainless steel water coolers for hostels, clinics and coaching centres along Medical College Road.'],
    ['q'=>'Can you provide alkaline RO purifiers for apartments on Medical College Road?','a'=>'Yes, our Alkaline RO + UV models balance water pH and retain essential minerals while reducing high overhead-tank TDS.'],
    ['q'=>'How fast can you handle an urgent clinic RO repair on Medical College Road?','a'=>'We prioritize urgent breakdowns on Medical College Road with same-day technician dispatch and carry common booster pumps, SMPS and filters on hand.']
   ]
  ],
  'bundelkhand-university'=>[
   'water_source'=>'Deep borewell & campus/PG supply',
   'tds_range'=>'600 – 1,500 ppm',
   'recommended'=>'Domestic RO + Commercial 25/50 LPH RO',
   'response_time'=>'Same-day technician dispatch',
   'nearby'=>'BU Campus, Khati Baba, Jhokan Bagh & Nearby PG Hostels',
   'related_slugs'=>['medical-college-road','shivaji-nagar','kanpur-road','cantt-area'],
   'intro'=>'Close to our Khati Baba store, families, faculty residences, PGs and coaching centres around Bundelkhand University get rapid RO sales, low-cost servicing starting at ₹250, and commercial water cooler RO setups.',
   'repair_note'=>'Rapid turnaround from our nearby Khati Baba store for motor faults, choked pre-filters, float switches and TDS issues.',
   'install_note'=>'Affordable domestic RO installations for student flats and heavy-duty commercial RO systems for PG hostels and canteens.',
   'maintenance_note'=>'Cost-effective AMC plans and quick filter swaps to keep high-demand hostel and family purifiers running smoothly.',
   'faqs'=>[
    ['q'=>'Where is Shree Ji Enterprises located relative to Bundelkhand University?','a'=>'Our store is right nearby in Kamal Singh Colony, Khati Baba, Jhansi — enabling ultra-fast technician dispatch and walk-in spare support for BU campus and surrounding colonies.'],
    ['q'=>'Do you offer budget-friendly RO servicing for student flats near BU?','a'=>'Yes. Standard inspection and repair visits start at just ₹250, and we clearly tell you which filter actually needs replacement before spending anything extra.'],
    ['q'=>'Can you set up a commercial RO plant for a PG hostel or mess near Bundelkhand University?','a'=>'Yes, we supply 25 LPH and 50 LPH commercial RO systems tailored for PG hostels, coaching institutes and canteens around the university.']
   ]
  ],
  'gwalior-road'=>[
   'water_source'=>'Borewell & highway colony tanks',
   'tds_range'=>'500 – 1,400 ppm',
   'recommended'=>'RO + UV + Whole-Home Water Softener',
   'response_time'=>'Same-day scheduled visit',
   'nearby'=>'Gwalior Road Colonies, Karari, Industrial Plots & Petrol Pumps',
   'related_slugs'=>['sipri-bazar','civil-lines','kanpur-road','nagra'],
   'intro'=>'Homes, showrooms and workshops along Gwalior Road often face hard scale in taps as well as high drinking-water TDS. We provide both kitchen RO purifiers and ORG water softeners for complete water care.',
   'repair_note'=>'Comprehensive repair of high-TDS domestic RO units, commercial plants and water softener regeneration valves along Gwalior Road.',
   'install_note'=>'Site-assessed installation of drinking water ROs, whole-house water softeners and commercial workshop RO setups.',
   'maintenance_note'=>'Scheduled filter changes and softener resin care to protect geysers, taps, washing machines and RO membranes.',
   'faqs'=>[
    ['q'=>'Besides drinking ROs, do you install water softeners on Gwalior Road?','a'=>'Yes. Many homes and villas on Gwalior Road experience white scale on bathroom fittings and geysers; we supply and install ORG water softeners alongside kitchen RO purifiers.'],
    ['q'=>'Do you service commercial RO units for showrooms and factories on Gwalior Road?','a'=>'Yes, we service and supply 25–100 LPH commercial RO plants and BW-4040 membranes for workplaces along Gwalior Road and Karari.'],
    ['q'=>'How do I schedule a water TDS & hardness test on Gwalior Road?','a'=>'Call +91 73760 98599 or message us on WhatsApp to book a same-day technician visit at your home or workplace.']
   ]
  ],
  'kanpur-road'=>[
   'water_source'=>'Borewell & commercial supply lines',
   'tds_range'=>'550 – 1,550 ppm',
   'recommended'=>'RO + UV + Commercial 25–100 LPH RO',
   'response_time'=>'Same-day scheduled visit',
   'nearby'=>'Kanpur Chungi, Kochhabhawar, Warehouses & Residential Colonies',
   'related_slugs'=>['medical-college-road','bundelkhand-university','gwalior-road','shivaji-nagar'],
   'intro'=>'Whether you run an office, showroom, school or family home on Kanpur Road, our technicians deliver fast RO repairs, new domestic purifier installations, and commercial RO plant servicing with genuine BW-4040 membranes.',
   'repair_note'=>'Commercial pressure-pump servicing, membrane replacement and domestic RO repairs across Kanpur Chungi and Kochhabhawar.',
   'install_note'=>'Turnkey installation for residential townships, schools, offices and industrial warehouses along Kanpur Road.',
   'maintenance_note'=>'Preventive domestic & commercial AMC packages that avoid unexpected downtime and keep output water TDS consistent.',
   'faqs'=>[
    ['q'=>'Do you service 50 LPH and 100 LPH commercial RO plants on Kanpur Road?','a'=>'Yes. We carry genuine commercial membranes (including Orvino BW-4040), high-pressure pumps and cartridge housings for offices, schools and warehouses on Kanpur Road.'],
    ['q'=>'Do your technicians visit residential colonies beyond Kanpur Chungi and Kochhabhawar?','a'=>'Yes, we cover residential colonies, townships and establishments along the Kanpur Road corridor with scheduled same-day visits.'],
    ['q'=>'Can I buy genuine RO spare parts or AMC plans for multiple office purifiers?','a'=>'Yes, our Business Care AMC plans cover scheduled multi-unit servicing and priority breakdown support across Kanpur Road.']
   ]
  ],
  'shivaji-nagar'=>[
   'water_source'=>'Residential borewell & municipal lines',
   'tds_range'=>'450 – 1,250 ppm',
   'recommended'=>'RO + UV + Alkaline Purifier',
   'response_time'=>'Same-day doorstep visit',
   'nearby'=>'Shivaji Nagar Blocks, University Road & Nearby Residential Lanes',
   'related_slugs'=>['bundelkhand-university','medical-college-road','sadar-bazar','civil-lines'],
   'intro'=>'Families in Shivaji Nagar trust Shree Ji Enterprises for honest filter-change advice, leakage & low-flow fixes, and affordable annual maintenance plans (AMC) that keep drinking water pure year-round.',
   'repair_note'=>'Quick doorstep repair for water leakage, auto-cut sensor issues, slow purification and unpleasant taste in Shivaji Nagar homes.',
   'install_note'=>'Clean wall-mounted RO installations with TDS calibration and full operational demonstration for family members.',
   'maintenance_note'=>'Popular Essential Care (₹1,499/yr) and Complete Care (₹2,499/yr) AMC plans for hassle-free annual protection.',
   'faqs'=>[
    ['q'=>'Which AMC plan is best for families in Shivaji Nagar, Jhansi?','a'=>'Our Complete Care AMC (₹2,499/year) includes 4 scheduled preventive visits, zero labour charges, priority breakdown support and 10% off spare parts.'],
    ['q'=>'How often do sediment and carbon filters need replacing in Shivaji Nagar?','a'=>'With Shivaji Nagar’s 450–1,250 ppm water supply, pre-filters usually last 4–6 months and internal RO membranes 12–18 months depending on daily family usage.'],
    ['q'=>'Do you test water TDS before suggesting a new purifier in Shivaji Nagar?','a'=>'Yes, we measure your home’s raw water TDS first so you only pay for the purification stages your water actually needs.']
   ]
  ],
  'premnagar'=>[
   'water_source'=>'Borewell & local colony tankers',
   'tds_range'=>'600 – 1,500 ppm',
   'recommended'=>'RO + UV + UF Domestic RO',
   'response_time'=>'Same-day visit',
   'nearby'=>'Premnagar Main Market, Hansari Border & Nearby Mohallas',
   'related_slugs'=>['nagra','babina','sipri-bazar','cantt-area'],
   'intro'=>'Covering Premnagar homes with doorstep water TDS testing, brand-new RO purifier sales, membrane replacements and quick troubleshooting for slow water flow, bad taste, or motor noise.',
   'repair_note'=>'Noisy booster pump replacement, choked membrane swaps, adapter repairs and tank sanitisation across Premnagar.',
   'install_note'=>'Affordable domestic RO purifier setup and pre-filter housing installation for borewell-fed homes in Premnagar.',
   'maintenance_note'=>'Routine filter health checks and budget-friendly AMC support to keep Premnagar family purifiers trouble-free.',
   'faqs'=>[
    ['q'=>'Why does my RO pump make loud humming or vibrating noise in Premnagar?','a'=>'Hard sediment buildup or low inlet pressure in Premnagar borewell lines often strains the booster pump. Our technician checks inlet flow, pre-filter blockage and pump bearings on-site.'],
    ['q'=>'Are genuine RO filters and membranes available for doorstep delivery in Premnagar?','a'=>'Yes, our technicians bring genuine sediment, carbon, UF/alkaline cartridges and RO membranes right to your doorstep in Premnagar.'],
    ['q'=>'Do you cover Hansari and areas near Premnagar Main Market?','a'=>'Yes, we serve Premnagar Main Market, Hansari border colonies and neighbouring lanes with same-day doorstep visits.']
   ]
  ],
  'babina'=>[
   'water_source'=>'Town supply & hard borewell water',
   'tds_range'=>'550 – 1,600 ppm',
   'recommended'=>'High-TDS RO + UV + Alkaline / Commercial RO',
   'response_time'=>'Scheduled same-day / next-day visit',
   'nearby'=>'Babina Cantt, Babina Town Market & Station Road',
   'related_slugs'=>['premnagar','nagra','cantt-area','sipri-bazar'],
   'intro'=>'Extending trusted Shree Ji Enterprises water purifier sales, installation, commercial RO plants and servicing from Jhansi to homes and businesses in Babina with genuine spare parts and transparent quotes.',
   'repair_note'=>'Complete fault diagnostics, high-TDS membrane replacements and pump repairs for Babina homes, quarters and shops.',
   'install_note'=>'Scheduled doorstep delivery and installation of domestic RO purifiers and commercial RO units across Babina Cantt & Town.',
   'maintenance_note'=>'Planned preventive servicing and genuine spare part kits so Babina households never run out of clean drinking water.',
   'faqs'=>[
    ['q'=>'Does Shree Ji Enterprises send technicians from Jhansi to Babina?','a'=>'Yes. We provide scheduled same-day and next-day RO installation, repair and AMC visits across Babina Cantt, Babina Town Market and Station Road.'],
    ['q'=>'Which purifier handles Babina’s hard borewell water best?','a'=>'Because Babina borewell TDS can reach 1,500+ ppm, a heavy-duty RO + UV + Alkaline purifier with a high-rejection membrane and external spun filter gives the longest life.'],
    ['q'=>'Can I confirm visit timing and estimate before the technician leaves Jhansi for Babina?','a'=>'Yes, call +91 73760 98599 or message on WhatsApp to confirm the visit slot and transparent service estimate upfront.']
   ]
  ]
 ];

 return $profiles;
}

function area_seo_profile(string $area): array {
 global $content;
 $profiles=$content['area_profiles'] ?? default_area_profiles();
 $slug=area_slug($area);
 if(isset($profiles[$slug])) {
  $profile=$profiles[$slug];
  foreach($profile['faqs']??[] as $index=>$faq) {
   $profile['faqs'][$index]['a']=str_replace('+91 73760 98599',site_phone(),$faq['a']);
  }
  return $profile;
 }

 return [
  'water_source'=>'Borewell, tanker & municipal supply',
  'tds_range'=>'400 – 1,400 ppm',
  'recommended'=>'RO + UV + UF / Alkaline Purifier',
  'response_time'=>'Same-day doorstep visit',
  'nearby'=>$area.' & nearby Jhansi neighbourhoods',
  'related_slugs'=>['civil-lines','sipri-bazar','nagra','sadar-bazar'],
  'intro'=>'Looking for reliable RO water purifier sales, installation or repair in '.$area.', Jhansi? Shree Ji Enterprises provides doorstep TDS testing, genuine replacement filters, and experienced technician support across '.$area.'.',
  'repair_note'=>'Fast diagnosis and repair for leakage, slow flow, motor faults and TDS changes in '.$area.'.',
  'install_note'=>'Neat wall-mounted or under-sink RO installation and post-setup TDS verification in '.$area.'.',
  'maintenance_note'=>'Preventive AMC care and genuine replacement cartridges across '.$area.', Jhansi.',
  'faqs'=>[
   ['q'=>'How fast can an RO technician reach '.$area.', Jhansi?','a'=>'Our technicians cover '.$area.' daily between 9:00 AM and 8:00 PM with same-day visits available.'],
   ['q'=>'What are RO service and installation charges in '.$area.'?','a'=>'Inspection and servicing start at ₹250 and new installations start at ₹350, with parts quoted transparently before work begins.'],
   ['q'=>'Which RO purifier brands do you service in '.$area.'?','a'=>'We service Kent, Aquaguard, Pureit, Livpure, Blue Mount, AO Smith, Omega, Blue Star and commercial RO plants.']
  ]
 ];
}
