<?php
// Local SEO landing pages for every region we target.
//   /packers-and-movers-{region}  -> region page (haryana, punjab, chandigarh, goa, mumbai)
//   /packers-and-movers-{city}    -> city / area page inside a region
// Served by city.php. Haryana's cities live in partials/haryana-data.php;
// the other regions are defined below. City slugs must be unique across all
// regions and must not clash with a region slug.
//
// City fields: name, district ('' to hide), hindi, group, about, near (slugs),
// areas (optional), in (optional: state shown after the name when it differs
// from the region, e.g. Mohali in the Chandigarh region is in Punjab).

require_once __DIR__ . '/haryana-data.php';

$locations = [];

// ---------------------------------------------------------------- Haryana
$locations['haryana'] = [
    'name' => 'Haryana', 'hindi' => 'हरियाणा', 'focus' => 'hisar',
    'title' => 'Packers and Movers in Haryana — Hisar, Sirsa, Rohtak & More',
    'desc' => 'Packers and movers across Haryana: Hisar, Sirsa, Rohtak, Karnal, Gurugram, Faridabad and ' . (count($haryanaCities) - 6) . '+ more towns. Home shifting, car and bike transport.',
    'keywords' => 'packers and movers in haryana, packers and movers hisar, haryana packers movers, car transport haryana, bike transport haryana, home shifting haryana, packers and movers near me',
    'hero' => 'Home shifting, office relocation, car transport and bike transport from every city and town in Haryana.',
    'heading' => 'Trusted Packers and Movers Across Haryana',
    'intro' => [
        'We move homes, offices, cars and bikes from every corner of Haryana, from Hisar, Hansi and Fatehabad in the west to Karnal, Panipat and Ambala on the GT Road and Gurugram and Rewari in the south. Our team packs your goods with proper material, loads them carefully and delivers to your new address anywhere in India, with transit insurance and shipment tracking.',
        'Our Haryana office is in Hisar (' . SITE_HISAR_ADDRESS . '), so we serve every sector and colony of Hisar city and the towns around it, including Hansi, Barwala, Uklana, Adampur and Narnaund, quickly and locally.',
    ],
    'cities_label' => 'Cities in Haryana',
    'cities_note' => 'Every district of Haryana is covered. Pick your city for local details.',
    'groups' => $haryanaGroups,
    'cities' => $haryanaCities,
    'routes' => $haryanaRoutes,
    'quick' => ['Delhi NCR', 'about one day'],
    'car_to' => 'Delhi NCR, Chandigarh, Jaipur, Mumbai, Bengaluru',
    'faqs' => [
        ['Which cities in Haryana do you serve?', 'We pick up from every district of Haryana, including Hisar, Hansi, Fatehabad, Sirsa, Bhiwani, Jind, Rohtak, Kaithal, Karnal, Panipat, Sonipat, Ambala, Rewari, Gurugram and Faridabad, along with the towns and villages around them.'],
        ['How much do packers and movers charge in Haryana?', 'The cost depends on how much you are moving, the distance and the type of vehicle needed. Share your pickup and drop city on our quote page or call ' . SITE_PHONE_DISPLAY . ' and we will give you a clear estimate, free of charge.'],
        ['Do you transport cars and bikes from Haryana to other states?', 'Yes. We move cars by closed or open carrier and bikes in proper packing from any Haryana city to all major cities in India, with transit insurance.'],
        ['How long does shifting from Haryana to Delhi NCR take?', 'Moves from most Haryana cities to Delhi NCR are usually delivered in about one day. Long routes like Mumbai, Bengaluru or Kolkata typically take 4–7 days.'],
        ['Is my household goods shifting insured?', 'Yes, transit insurance is available for every move, and our team packs fragile items such as glassware, TVs and furniture with proper material.'],
    ],
];

// ---------------------------------------------------------------- Punjab
$locations['punjab'] = [
    'name' => 'Punjab', 'hindi' => 'पंजाब', 'focus' => 'amritsar',
    'title' => 'Packers and Movers in Punjab — Amritsar, Ludhiana, Jalandhar',
    'desc' => 'Packers and movers across Punjab: Amritsar, Ludhiana, Jalandhar, Patiala, Bathinda, Pathankot and more — home shifting, car and bike transport.',
    'keywords' => 'packers and movers in punjab, packers and movers amritsar, packers and movers ludhiana, packers and movers jalandhar, car transport punjab, bike transport punjab, home shifting punjab',
    'hero' => 'Home shifting, office relocation, car transport and bike transport from every city and town in Punjab.',
    'heading' => 'Trusted Packers and Movers Across Punjab',
    'intro' => [
        'We move homes, offices, cars and bikes from all over Punjab: Amritsar, Tarn Taran and Gurdaspur in Majha, Ludhiana, Patiala and Sangrur in Malwa, and Jalandhar, Hoshiarpur and Phagwara in Doaba. Every move gets proper packing, careful loading, transit insurance and shipment tracking, and we deliver to any city in India.',
        'Amritsar is one of our operational hubs, so moves from Amritsar and the towns around it are handled by a team that knows the city well.',
    ],
    'cities_label' => 'Cities in Punjab',
    'cities_note' => 'Pick your city for local details. Towns and villages around each city are covered too.',
    'groups' => [
        'majha' => 'Majha (Amritsar Region)',
        'doaba' => 'Doaba (Jalandhar Region)',
        'malwa' => 'Malwa (Ludhiana, Patiala, Bathinda)',
    ],
    'cities' => [
        'amritsar' => [
            'name' => 'Amritsar', 'district' => 'Amritsar', 'hindi' => 'अमृतसर', 'group' => 'majha',
            'about' => 'Amritsar is one of our operational hubs. Home to the Golden Temple and a big trade and tourism centre close to the Wagah border, Amritsar sees regular moves to Delhi NCR, Chandigarh, Mumbai and the rest of India. Our local team handles home shifting, office moves and car and bike transport from every part of the city.',
            'areas' => ['Ranjit Avenue', 'Green Avenue', 'Lawrence Road', 'Majitha Road', 'Batala Road', 'GT Road', 'Mall Road', 'Basant Avenue', 'Chheharta', 'Putligarh', 'Model Town', 'Airport Road'],
            'near' => ['tarn-taran', 'batala', 'gurdaspur', 'jalandhar', 'kapurthala', 'pathankot'],
            'title' => 'Packers and Movers in Amritsar | Home, Car & Bike Transport',
            'desc' => 'Packers and movers in Amritsar with a local team: home shifting in Ranjit Avenue, Green Avenue and the walled city, plus car and bike transport across India.',
            'local' => [
                ['Home Shifting Across Amritsar, from Ranjit Avenue to the Walled City', 'Amritsar has two very different kinds of moves. In planned colonies such as Ranjit Avenue, Green Avenue, Basant Avenue and Model Town, and along Lawrence Road and Majitha Road, a truck can usually stand at the gate and a house is packed and loaded in one run. Inside the old walled city around the Golden Temple and in the busy bazaars, lanes are too narrow for a truck, so we carry goods out by hand or with a small vehicle to the nearest road where the truck can wait. Tell us your colony and floor when you book and we plan the crew and vehicle for it.'],
                ['Car Transport from Amritsar', 'Amritsar sits at the start of the GT Road towards Jalandhar, Ludhiana and Delhi, so car carriers load here regularly for Delhi NCR, Chandigarh, Jaipur, Mumbai, Pune and Bengaluru. We collect the car from your home, photograph its condition and note the fuel level before loading, and move it on an open or a closed carrier. Many Amritsar families send a car to a son or daughter working in another city, or bring one back from there, and both directions are booked the same way.'],
                ['Transfer, Student and NRI Family Moves', 'Amritsar has a large cantonment, Guru Nanak Dev University, medical colleges and a lot of families with members working abroad or in other states. That means many of our bookings here are transfers with short notice, end-of-session student moves, and households being shifted or put into storage while the family is overseas. We make an inventory, label cartons room by room and give you a GST invoice that works for reimbursement claims.'],
                ['Amritsar to Delhi, Chandigarh and the Rest of India', 'The routes we run most often from Amritsar are down the GT Road to Jalandhar, Ludhiana and Delhi NCR, across to Chandigarh and Mohali, and north to Pathankot and Jammu. Punjab cities are usually loaded and delivered the same day, Delhi NCR in about one to two days, and long routes such as Mumbai, Pune, Bengaluru and Hyderabad are quoted with a transit window. Amritsar se Delhi ya Chandigarh saman bhejna ho to hamari local team packing se delivery tak sab sambhalti hai.'],
                ['Moving to Amritsar from Delhi, Bengaluru and Other Cities', 'Packers and movers for a move into Amritsar work the same way as a move out of it: we pack at your old home, move the goods on the highway, and unload at your new address, whether it is in Ranjit Avenue, Green Avenue, Model Town or a flat near the airport road. Most inbound moves come from Delhi NCR, Chandigarh and Bengaluru. Tell us the delivery colony and the floor, and we plan the vehicle for it and give you the transit time as a range once the route is fixed.'],
            ],
            'faqs' => [
                ['Can you shift a house from inside the walled city of Amritsar?', 'Yes. Where the lane is too narrow for a truck, our team carries the goods to the nearest wide road or uses a smaller vehicle to shuttle them out, and the truck is loaded there. Mention that your home is in the old city when you book so we send enough hands.'],
                ['Do you shift goods within Amritsar, for example Ranjit Avenue to Model Town?', 'Yes. Local shifting inside Amritsar is one of our most common jobs, from a single room to a full kothi or a shop, and is normally finished in one day with our own cartons and wrapping material.'],
                ['Can you store household goods in Amritsar while our family is abroad?', 'Yes. We pack and list everything on an inventory, keep it in storage for as long as you need, and deliver it to your home in Amritsar or any other city when you are ready.'],
                ['Do you offer bike transport in Amritsar?', 'Yes. We collect a bike from your home in Amritsar, pack and secure it, and deliver it to your address in another city. It can go on its own or together with your household goods.'],
            ],
        ],
        'tarn-taran' => [
            'name' => 'Tarn Taran', 'district' => 'Tarn Taran', 'hindi' => 'तरन तारन', 'group' => 'majha',
            'about' => 'Tarn Taran is a district headquarters just south of Amritsar, known for the Sri Tarn Taran Sahib gurdwara. We pick up household goods, cars and bikes from Tarn Taran and nearby villages and deliver them anywhere in India.',
            'near' => ['amritsar', 'kapurthala', 'firozpur', 'batala'],
            'local' => [
                ['Home Shifting in Tarn Taran Town and Villages', 'Many of our Tarn Taran bookings come from the villages around the town as much as from the town itself. Village homes often have wide courtyards but narrow approach roads, so we confirm the route before sending the vehicle and switch to a smaller one for the last stretch when needed. We pack furniture, the kitchen and trunks properly so they survive long journeys, and label each carton.'],
                ['Moves from Tarn Taran to Amritsar and Beyond', 'Tarn Taran is close to Amritsar, so local moves between the two are usually done in a single day. Longer moves go out via Amritsar and the GT Road to Jalandhar, Ludhiana, Delhi NCR and the rest of India, and cars and bikes can travel with the household goods or on their own carrier.'],
            ],
            'faqs' => [
                ['Do you pick up from villages around Tarn Taran?', 'Yes. Share the village name and the road to the house when you book, so we send a vehicle that can reach it.'],
                ['Can I send a car or bike from Tarn Taran to another state?', 'Yes. Cars go on a carrier with doorstep pickup, and bikes are packed and sent as a parcel or with your household goods.'],
            ],
        ],
        'batala' => [
            'name' => 'Batala', 'district' => 'Gurdaspur', 'hindi' => 'बटाला', 'group' => 'majha',
            'about' => 'Batala is a historic industrial town in Gurdaspur district between Amritsar and Gurdaspur. Families and businesses here use us for home shifting, factory and shop goods, and car and bike transport to other states.',
            'near' => ['amritsar', 'gurdaspur', 'tarn-taran', 'pathankot'],
            'local' => [
                ['Home Shifting in Batala', 'Batala is an old town with a mix of newer colonies and tight inner-city lanes. In the colonies a truck can come to the gate; in the old parts of the town we bring goods out with a smaller vehicle. We dismantle and wrap furniture, pack fragile items in cartons and label everything by room so unpacking is simple.'],
                ['Factory and Workshop Goods from Batala', 'Batala has a long history of foundries, machine workshops and agricultural implement makers, so we also move machinery, tools and finished goods for small industrial units. Heavy items are wrapped or crated and loaded with the right equipment, and you get the documents your accounts need.'],
            ],
            'faqs' => [
                ['Do you move machinery from small factories in Batala?', 'Yes. We survey the unit first, then wrap or crate machinery and load it with suitable equipment and crew.'],
                ['How long does a move from Batala to Amritsar take?', 'Batala to Amritsar is a short run and is usually loaded and delivered on the same day.'],
            ],
        ],
        'gurdaspur' => [
            'name' => 'Gurdaspur', 'district' => 'Gurdaspur', 'hindi' => 'गुरदासपुर', 'group' => 'majha',
            'about' => 'Gurdaspur is a district headquarters in northern Punjab between Batala and Pathankot. We provide doorstep packing, home shifting and vehicle transport from Gurdaspur, including many transfers for defence and government families.',
            'near' => ['batala', 'pathankot', 'amritsar', 'hoshiarpur'],
            'local' => [
                ['Home and Transfer Moves in Gurdaspur', 'Gurdaspur is a district headquarters with many government offices and defence families in the area, so a lot of our work here is transfers: packing a house at short notice, listing every item and delivering it to the next posting anywhere in India. We give a GST invoice and the documents needed for reimbursement.'],
                ['Gurdaspur to Pathankot, Amritsar and the Rest of India', 'Short moves to Batala, Pathankot and Amritsar are usually same-day jobs. Longer moves head down to Jalandhar and the GT Road towards Delhi NCR and beyond, and cars and bikes can travel with your household goods or on their own.'],
            ],
            'faqs' => [
                ['Do you handle defence and government transfer moves from Gurdaspur?', 'Yes. We pack with proper material, make an inventory and give you a GST invoice for your claim.'],
                ['Can you pick up from villages around Gurdaspur?', 'Yes. Tell us the exact location and road so we send a vehicle that can reach it.'],
            ],
        ],
        'pathankot' => [
            'name' => 'Pathankot', 'district' => 'Pathankot', 'hindi' => 'पठानकोट', 'group' => 'majha',
            'about' => 'Pathankot sits where Punjab meets Jammu & Kashmir and Himachal Pradesh, with a large cantonment and air base. We handle transfer moves, household shifting and car and bike transport from Pathankot to anywhere in India.',
            'near' => ['gurdaspur', 'batala', 'hoshiarpur', 'amritsar'],
            'local' => [
                ['Defence Transfer Moves from Pathankot Cantonment', 'Pathankot has a large cantonment and an air force station, so transfers are a big part of our work here. A posting usually comes with short notice and a claim to file afterwards, so we pack with proper material, make an inventory, label cartons room by room and give a GST invoice. If the next quarter is not ready, goods can be held in storage until it is.'],
                ['Gateway to Jammu, Himachal and Punjab', 'Pathankot sits where Punjab meets Jammu & Kashmir and Himachal Pradesh, so moves go in every direction: towards Jammu, up the hill roads to Dalhousie, Dharamshala and Kangra, and down to Amritsar, Jalandhar and Delhi NCR. For hill destinations we confirm what size of vehicle can reach the new address before quoting.'],
                ['Car and Bike Transport from Pathankot', 'We collect cars from your home or quarter in Pathankot, photograph the condition and fuel level, and move them on an open or closed carrier to any city. Bikes are packed and can travel alone or with your household goods.'],
            ],
            'faqs' => [
                ['Can you move goods from Pathankot to Dharamshala or Dalhousie?', 'Yes. We check the road to the new address first and use a smaller vehicle for the final stretch if the lane needs it.'],
                ['Do you give a GST invoice for defence transfer claims?', 'Yes. Every transfer move comes with a GST invoice, an inventory and the transport documents your unit needs.'],
            ],
        ],
        'jalandhar' => [
            'name' => 'Jalandhar', 'district' => 'Jalandhar', 'hindi' => 'जालंधर', 'group' => 'doaba',
            'about' => 'Jalandhar is the main city of the Doaba region, known for sports goods, leather and its large cantonment. We move homes, offices and vehicles from Jalandhar to Delhi NCR, Chandigarh, Mumbai, Bengaluru and every major city in India.',
            'areas' => ['Model Town', 'Urban Estate', 'Jalandhar Cantt', 'Basti Sheikh', 'Rama Mandi', 'Defence Colony', 'Adarsh Nagar', 'Nakodar Road', 'GT Road', 'Guru Teg Bahadur Nagar'],
            'near' => ['phagwara', 'kapurthala', 'hoshiarpur', 'ludhiana', 'amritsar'],
            'desc' => 'Packers and movers in Jalandhar: home shifting in Model Town, Urban Estate and Jalandhar Cantt, shop and sports goods moves, car and bike transport.',
            'local' => [
                ['Home Shifting in Model Town, Urban Estate and Jalandhar Cantt', 'Most of Jalandhar\'s family homes are kothis and builder floors in colonies such as Model Town, Urban Estate, Defence Colony, Guru Teg Bahadur Nagar and Adarsh Nagar, where a truck can usually park at the gate. Older areas around Rama Mandi and the inner city have tighter lanes, and there we use a smaller vehicle to bring goods out to the road. We dismantle beds and almirahs, pack the kitchen and fragile items in cartons, and label every carton by room.'],
                ['Sports Goods, Leather and Shop Moves', 'Jalandhar is known for its sports goods and leather industries, and a share of our work here is commercial: stock and machinery from units around Basti Sheikh and the industrial areas, showroom fittings and shop goods. Stock is packed so it stays dry and in order, machinery is wrapped or crated, and you get an invoice and transport documents for your accounts.'],
                ['Transfer and NRI Family Moves from Jalandhar', 'With the cantonment, NIT Jalandhar, Lovely Professional University next door at Phagwara, and a large number of Doaba families with members abroad, Jalandhar sees many transfers, student moves and houses being packed for a long absence. We can hold goods in storage and deliver them later, and we make an inventory so nothing is lost track of.'],
                ['Car Transport and Routes from Jalandhar', 'Jalandhar is on the GT Road (NH-44), so carriers pass through constantly for Delhi NCR, Chandigarh, Jaipur, Mumbai and Bengaluru. We photograph the car and note its fuel level before loading. Amritsar, Ludhiana and the rest of Punjab are usually same-day runs, and Delhi NCR about one day by road.'],
                ['Delhi to Jalandhar and Other Inbound Moves', 'If you are shifting into Jalandhar from Delhi NCR, Chandigarh or further away, we load at your old address and deliver to your new one in Model Town, Urban Estate, the Cantt area or any other colony. The GT Road (NH-44) is the main line between Delhi and Jalandhar, and a move on it is usually loaded one day and delivered the next, depending on distance and load. Your goods are packed room by room, so unloading at the Jalandhar end follows the same labelled order.'],
            ],
            'faqs' => [
                ['Do you shift houses within Jalandhar, for example Model Town to Urban Estate?', 'Yes. Local moves inside Jalandhar are among our most common bookings and are usually packed, moved and unloaded in one day.'],
                ['Can you move a shop or sports goods stock in Jalandhar?', 'Yes. We pack stock carton by carton with a list, wrap or crate machinery, and plan the move outside your working hours where possible.'],
                ['How long does a move from Jalandhar to Delhi take?', 'Jalandhar to Delhi NCR is usually loaded one day and delivered the next, depending on when loading finishes and the entry timings at the new address.'],
                ['Do you move households from Delhi to Jalandhar?', 'Yes. We move goods in both directions between Delhi NCR and Jalandhar, with doorstep packing, loading and delivery. Transit is usually one to two days depending on the load.'],
            ],
        ],
        'kapurthala' => [
            'name' => 'Kapurthala', 'district' => 'Kapurthala', 'hindi' => 'कपूरथला', 'group' => 'doaba',
            'about' => 'Kapurthala is a former princely city near Jalandhar, home to the Rail Coach Factory. We arrange home shifting and car and bike transport from Kapurthala, Sultanpur Lodhi and the villages around them.',
            'near' => ['jalandhar', 'phagwara', 'amritsar', 'tarn-taran'],
            'local' => [
                ['Home Shifting in Kapurthala and Sultanpur Lodhi', 'Kapurthala is a planned former princely city with wide roads in most colonies, so loading is usually straightforward. We also pick up from Sultanpur Lodhi, Phagwara and the villages around them, and plan a smaller vehicle where the approach road is narrow.'],
                ['Rail Coach Factory and Transfer Moves', 'The Rail Coach Factory and government offices bring regular transfers to Kapurthala. For those moves we make an inventory, label every carton and provide a GST invoice for reimbursement, and goods can go into storage if the next house is not yet allotted.'],
            ],
            'faqs' => [
                ['Do you handle RCF and railway transfer moves from Kapurthala?', 'Yes. We pack, list and deliver your household to the next posting and give you the documents needed for your claim.'],
                ['Do you cover Sultanpur Lodhi?', 'Yes. We pick up from Sultanpur Lodhi and the villages around it as well as Kapurthala city.'],
            ],
        ],
        'phagwara' => [
            'name' => 'Phagwara', 'district' => 'Kapurthala', 'hindi' => 'फगवाड़ा', 'group' => 'doaba',
            'about' => 'Phagwara is a busy town on the GT Road between Jalandhar and Ludhiana, home to Lovely Professional University. We move student and family households, shop goods, cars and bikes from Phagwara to all over India.',
            'near' => ['jalandhar', 'ludhiana', 'kapurthala', 'hoshiarpur'],
            'local' => [
                ['Student Moves from LPU and Phagwara', 'Lovely Professional University brings thousands of students to Phagwara from across India, and the end of every session means a wave of small moves: a bike, a mattress, a study table and some cartons from a hostel or PG. We book these as part-loads, so you pay for the space used, and the bike travels with your cartons. We deliver to every state, so a move home to Bihar, Kerala or the North-East is booked the same way as one to Delhi.'],
                ['Home and Shop Shifting on the GT Road', 'Phagwara sits on the GT Road between Jalandhar and Ludhiana, so family moves and shop goods leave easily in both directions and onward to Delhi NCR. Short moves to Jalandhar or Ludhiana are usually same-day jobs.'],
            ],
            'faqs' => [
                ['Can you send my bike and luggage home from LPU?', 'Yes. Bikes are packed in foam and corrugated sheets and can travel with your cartons in one part-load booking to any state.'],
                ['Do you move families and shops in Phagwara too?', 'Yes. We handle full house moves and shop goods from Phagwara, not just student moves.'],
            ],
        ],
        'hoshiarpur' => [
            'name' => 'Hoshiarpur', 'district' => 'Hoshiarpur', 'hindi' => 'होशियारपुर', 'group' => 'doaba',
            'about' => 'Hoshiarpur is a district headquarters at the foot of the Shivalik hills. Many families here have members abroad and across India, and we handle their household shifting and car and bike transport with careful packing.',
            'near' => ['jalandhar', 'phagwara', 'pathankot', 'gurdaspur'],
            'local' => [
                ['Home Shifting in Hoshiarpur and the Kandi Belt', 'Hoshiarpur sits at the foot of the Shivalik hills, and many homes in the town and the villages around it are large family houses with heavy wooden furniture. We dismantle and wrap that furniture properly, pack the kitchen and fragile items in cartons, and check the approach road for village addresses so the right vehicle comes.'],
                ['NRI Families and Long-Term Storage', 'A large number of Hoshiarpur families have members abroad. When a house is being closed for a long period, or goods have to wait for a family\'s return, we pack and list everything and keep it in storage, then deliver it when you are ready, to Hoshiarpur or any other city.'],
            ],
            'faqs' => [
                ['Can you store our household goods while we are abroad?', 'Yes. We pack and inventory everything and keep it in storage for as long as needed, then deliver it on your instruction.'],
                ['Do you pick up from villages around Hoshiarpur?', 'Yes. Share the village and the road to the house so we send a vehicle that can reach it.'],
            ],
        ],
        'ludhiana' => [
            'name' => 'Ludhiana', 'district' => 'Ludhiana', 'hindi' => 'लुधियाना', 'group' => 'malwa',
            'about' => 'Ludhiana is Punjab\'s largest city and its industrial capital, known for hosiery, cycles and machine parts. We handle house shifting, office and factory relocation, and car and bike transport from every part of Ludhiana to anywhere in India.',
            'areas' => ['Sarabha Nagar', 'Model Town', 'BRS Nagar', 'Dugri', 'Pakhowal Road', 'Ferozepur Road', 'Civil Lines', 'Focal Point', 'Haibowal', 'Rajguru Nagar', 'Shimlapuri', 'Gill Road', 'Sector 32', 'Chandigarh Road', 'Kitchlu Nagar', 'Barewal', 'Agar Nagar', 'Tagore Nagar', 'SBS Nagar', 'Rishi Nagar', 'Gurdev Nagar', 'Jamalpur', 'Ghumar Mandi'],
            'near' => ['phagwara', 'jalandhar', 'moga', 'sangrur', 'patiala'],
            'local' => [
                ['Home Shifting Across Ludhiana, from Sarabha Nagar to Sector 32', 'Ludhiana is a big city with very different kinds of addresses, and that decides the plan more than the distance does. In Sarabha Nagar, BRS Nagar, Kitchlu Nagar and Civil Lines the roads are wide and a full truck can usually stand at the gate, so a kothi is loaded quickly. Dugri, Haibowal, Shimlapuri and the lanes off Gill Road are denser, and there a smaller vehicle shuttles goods out to the main road. The newer flats on the Chandigarh Road side and around Sector 32 are lift jobs instead, planned around a gate pass and a booked service lift. Tell us your colony and floor when you book.'],
                ['Car Transport from Ludhiana', 'Ludhiana sits on the GT Road, the Delhi–Ambala–Ludhiana–Jalandhar corridor of NH-44, so vehicle carriers pass through the city constantly and loading here needs no detour. We collect the car from your colony or society, photograph its condition and fuel level before it goes on the carrier, and move it on an open carrier or a closed one if you would rather it travel covered. Carriers load from Ludhiana for Delhi NCR, Chandigarh, Jaipur, Mumbai, Pune, Bengaluru and Hyderabad as well as the Punjab cities. Bikes are wrapped in foam, bubble wrap and corrugated sheets and can travel on their own or with your household goods in one booking.'],
                ['Factory, Hosiery and Shop Goods Moving in Ludhiana', 'Ludhiana is Punjab\'s industrial capital, so a large share of our work here is commercial rather than household. We move knitting and stitching machines, looms and yarn from the hosiery units, machine tools and cycle and auto parts from the Focal Point and the industrial areas along Gill Road, and fittings and stock from the city\'s shops and showrooms. Machinery is wrapped or crated and loaded with the right equipment, stock is packed so it stays dry and in order, and the move is usually planned for a weekend or a night window so production and billing are not interrupted. You get an invoice and the transport documents your accounts team needs.'],
                ['Ludhiana to Delhi NCR, Chandigarh and the Rest of India', 'The routes we run most often from Ludhiana are south-east down the GT Road to Ambala, Delhi, Gurugram and Noida, across to Chandigarh, Mohali and Panchkula, and north-west to Jalandhar, Amritsar, Pathankot and Jammu. Chandigarh and the nearby Punjab cities are normally loaded and delivered the same day; Delhi NCR is usually a day to a day and a half. Longer runs such as Jaipur, Lucknow, Mumbai, Pune, Bengaluru and Hyderabad are quoted with an estimated transit window rather than a promise, and you can follow the shipment with your Bilty (LR) number on our tracking page. Ludhiana se Delhi ya Chandigarh ka saman aksar usi din load ho jata hai.'],
                ['Bike Transport from Ludhiana', 'Bike transport from Ludhiana is a door-to-door service: we collect the bike from your house, hostel or PG, wrap and secure it, and deliver it to your address in the other city. Bikes go on their own or alongside your household goods, and the common routes run from Ludhiana to Delhi NCR, Chandigarh, Jaipur, Mumbai and Bengaluru. Share the bike model and the pickup area, for example Dugri, Pakhowal Road or Ferozepur Road, and we confirm the plan and the delivery time as a range.'],
            ],
            'faqs' => [
                ['Do you shift goods within Ludhiana, for example Dugri to Sector 32?', 'Yes. Local shifting inside Ludhiana is one of our regular jobs, from a single PG room to a 3 BHK kothi or a shop. A local move is normally packed, moved and unloaded in one day, and we bring the cartons, bubble wrap and corrugated sheets with us. Where the society allows moving only in a fixed window, we plan the loading and unloading around that slot.'],
                ['Can you move just a bike and a few cartons from a hostel or PG in Ludhiana?', 'Yes. Ludhiana has a lot of students and young professionals around Punjab Agricultural University, the medical colleges and the engineering colleges, and end-of-session part-loads are a regular booking for us: a bike, a mattress, a study table and a dozen cartons. You are charged for the space actually used rather than for a full truck, and the bike and the cartons can travel in the same booking.'],
                ['Do you pick up from Khanna, Jagraon, Samrala and the towns around Ludhiana?', 'Yes. Along with every part of Ludhiana city we collect from Khanna, Jagraon, Samrala, Doraha, Machhiwara, Sahnewal and the villages around them. A village address is arranged the same way as a city one — tell us the exact location when you book so we send a vehicle that can reach the lane.'],
                ['Which vehicle is used for saman shifting in Ludhiana?', 'It depends on the load. A room or two of saman goes in a small loading vehicle, while a full house goes in a larger closed truck. Send us a rough inventory or a few photos and we recommend the right vehicle before booking.'],
            ],
        ],
        'patiala' => [
            'name' => 'Patiala', 'district' => 'Patiala', 'hindi' => 'पटियाला', 'group' => 'malwa',
            'about' => 'Patiala is a royal city and education centre, home to Punjabi University and Thapar Institute. We move homes, offices, cars and bikes from Patiala to Chandigarh, Delhi NCR and every major city in India.',
            'areas' => ['Urban Estate', 'Model Town', 'Leela Bhawan', 'Tripuri', 'Bhadson Road', 'Rajpura Road', 'Sanauri Adda', 'Gurbax Colony'],
            'near' => ['rajpura', 'sangrur', 'ludhiana'],
            'desc' => 'Packers and movers in Patiala: home shifting in Urban Estate, Model Town and Leela Bhawan, student moves near Punjabi University, car and bike transport.',
            'local' => [
                ['Home Shifting in Urban Estate, Model Town and Leela Bhawan', 'Patiala\'s family homes are spread between planned colonies such as Urban Estate, Model Town, Tripuri and Gurbax Colony, where a truck can stand at the gate, and the older parts of the city around Leela Bhawan and the old bazaars, where lanes are narrow and a smaller vehicle shuttles goods out. We dismantle and wrap furniture, pack the kitchen and fragile items in cartons, and label each one by room.'],
                ['Student and Faculty Moves near Punjabi University and Thapar', 'Punjabi University, Thapar Institute and the medical college bring students, faculty and hospital staff in and out of Patiala every session. Many of those moves are small: a bike, a bed, a study table and some cartons from a PG or hostel. We book them as part-loads, so you pay for the space used, and the bike can travel with the cartons.'],
                ['Car Transport and Routes from Patiala', 'From Patiala the busiest runs are to Chandigarh, Mohali and Zirakpur through Rajpura, down the highway to Ambala and Delhi NCR, and west to Sangrur and Bathinda. Tricity and Punjab moves are usually delivered the same day or the next, and cars go on open or closed carriers with a condition report at pickup and delivery.'],
            ],
            'faqs' => [
                ['Do you shift goods within Patiala, for example Tripuri to Urban Estate?', 'Yes. Local moves inside Patiala are usually finished in one day, and we bring the cartons and wrapping material with us.'],
                ['Can you move a hostel or PG room from Punjabi University or Thapar?', 'Yes. Small moves like a bike and a few cartons are booked as a part-load, so you do not pay for a full truck.'],
                ['How long does a move from Patiala to Chandigarh take?', 'Patiala to Chandigarh or Mohali is a short run and is normally loaded and delivered on the same day.'],
            ],
        ],
        'rajpura' => [
            'name' => 'Rajpura', 'district' => 'Patiala', 'hindi' => 'राजपुरा', 'group' => 'malwa',
            'about' => 'Rajpura is a growing town on the Delhi–Amritsar highway between Ambala and Chandigarh. We handle home shifting and car and bike transport from Rajpura, with quick road links to both Delhi and the Chandigarh tricity.',
            'near' => ['patiala', 'ludhiana'],
            'local' => [
                ['Home Shifting in Rajpura', 'Rajpura has grown quickly with new colonies and townships alongside the older town. In the newer areas a truck can usually reach the gate; in the older lanes we use a smaller vehicle. We pack furniture, the kitchen and fragile items in cartons and label them by room.'],
                ['Between Delhi and the Chandigarh Tricity', 'Rajpura is on the Delhi–Amritsar highway at the turn-off for Chandigarh, so it is one of the easiest places in Punjab to load for Delhi NCR in one direction and Zirakpur, Mohali and Chandigarh in the other. Tricity and Patiala moves are usually same-day jobs, and Delhi NCR is usually about a day.'],
            ],
            'faqs' => [
                ['How long does a move from Rajpura to Chandigarh take?', 'Rajpura to Chandigarh, Zirakpur or Mohali is a short run and is normally loaded and delivered on the same day.'],
                ['Do you move factory goods from Rajpura\'s industrial areas?', 'Yes. We wrap or crate machinery and stock and plan the move around your working hours.'],
            ],
        ],
        'sangrur' => [
            'name' => 'Sangrur', 'district' => 'Sangrur', 'hindi' => 'संगरूर', 'group' => 'malwa',
            'about' => 'Sangrur is a district headquarters in the Malwa belt between Patiala and Bathinda. We pick up household goods and vehicles from Sangrur, Sunam, Dhuri and nearby villages for delivery anywhere in India.',
            'near' => ['patiala', 'ludhiana', 'bathinda', 'moga'],
            'local' => [
                ['Home Shifting in Sangrur, Sunam and Dhuri', 'Along with Sangrur town, we pick up from Sunam, Dhuri, Malerkotla and the villages of the district. Town colonies usually allow a truck to reach the gate, while village addresses may need a smaller vehicle for the last stretch, so tell us the route when you book.'],
                ['Transfer Moves and Long-Distance Shifting', 'As a district headquarters Sangrur has many government employees on transfer. We pack with proper material, make an inventory and give a GST invoice for your claim, and deliver to Patiala, Chandigarh, Delhi NCR or anywhere in India.'],
            ],
            'faqs' => [
                ['Do you cover Sunam, Dhuri and Malerkotla?', 'Yes. We pick up from all of these towns and the villages around them.'],
                ['Can you move a government employee\'s household from Sangrur on transfer?', 'Yes. We provide an inventory, a GST invoice and the transport documents needed for reimbursement.'],
            ],
        ],
        'bathinda' => [
            'name' => 'Bathinda', 'district' => 'Bathinda', 'hindi' => 'बठिंडा', 'group' => 'malwa',
            'about' => 'Bathinda is the main city of south-west Punjab, with a big cantonment, refinery and AIIMS. We handle transfer moves, household shifting and car and bike transport from Bathinda to every part of India.',
            'near' => ['sangrur', 'moga', 'firozpur'],
            'desc' => 'Packers and movers in Bathinda: cantonment and refinery transfer moves, home shifting, AIIMS staff moves, plus car and bike transport across India.',
            'local' => [
                ['Cantonment and Transfer Moves from Bathinda', 'Bathinda has one of the largest cantonments in the country, so defence transfers are a steady part of our work. We pack with proper material, make an inventory, label cartons room by room and give a GST invoice for your claim. If the next accommodation is not ready, goods can be stored until it is.'],
                ['Refinery, AIIMS and University Staff Moves', 'The refinery, AIIMS Bathinda and the Central University of Punjab bring professionals and their families to the city from across India. Many arrive or leave on a fixed joining date, so we plan packing and delivery around it and send cars on a carrier so you do not have to drive across the country.'],
                ['Home Shifting Across Bathinda', 'Within the city we move families between colonies and from the older parts of town to newer housing, usually in a single day. Cartons, bubble wrap and corrugated sheets come with the crew.'],
            ],
            'faqs' => [
                ['Do you handle cantonment transfer moves in Bathinda?', 'Yes. Transfer moves come with an inventory, a GST invoice and storage if your next quarter is not ready.'],
                ['Can you send my car from Bathinda to another state?', 'Yes. We collect it from your home, record its condition and move it on an open or closed carrier to any city.'],
            ],
        ],
        'moga' => [
            'name' => 'Moga', 'district' => 'Moga', 'hindi' => 'मोगा', 'group' => 'malwa',
            'about' => 'Moga is a district headquarters between Ludhiana and Firozpur, in the heart of Punjab\'s farming belt. We move homes and vehicles from Moga and the villages around it, with careful packing for long-distance moves.',
            'near' => ['ludhiana', 'firozpur', 'bathinda', 'sangrur'],
            'local' => [
                ['Home Shifting in Moga and Nearby Villages', 'Moga is surrounded by a large farming belt, and many of our bookings come from the villages as well as the town. We check the approach road for village homes, pack heavy furniture and trunks properly for long journeys, and label every carton.'],
                ['NRI Families and Long-Distance Moves', 'A lot of Moga families have members abroad or in other states. We pack houses for long absences, store goods when needed, and move households, cars and bikes to Ludhiana, Chandigarh, Delhi NCR and anywhere in India.'],
            ],
            'faqs' => [
                ['Do you pick up from villages around Moga?', 'Yes. Share the village name and road so we send a vehicle that can reach the house.'],
                ['How long does a move from Moga to Ludhiana take?', 'Moga to Ludhiana is a short run and is usually loaded and delivered on the same day.'],
            ],
        ],
        'firozpur' => [
            'name' => 'Firozpur', 'district' => 'Firozpur', 'hindi' => 'फ़िरोज़पुर', 'group' => 'malwa',
            'about' => 'Firozpur is a border city with a large cantonment on the banks of the Sutlej. We handle transfer moves, home shifting and car and bike transport from Firozpur city and cantonment to anywhere in India.',
            'near' => ['moga', 'bathinda', 'tarn-taran'],
            'desc' => 'Packers and movers in Firozpur (Ferozepur): cantonment transfer moves, home shifting in the city and cantt, and car and bike transport across India.',
            'local' => [
                ['Cantonment Transfer Moves from Firozpur', 'Firozpur has a large cantonment, and postings in and out are a steady part of our work. We pack with proper material, make an inventory, label cartons room by room and give a GST invoice for your claim, and can store goods if the next quarter is not ready.'],
                ['Firozpur City and Long-Distance Moves', 'We move families within Firozpur city and cantonment and to Moga, Ludhiana, Bathinda, Amritsar, Delhi NCR and the rest of India. Cars go on a carrier with a condition report at pickup and delivery, and bikes can travel with your household goods.'],
            ],
            'faqs' => [
                ['Do you move defence families from Firozpur Cantonment?', 'Yes. We handle transfer moves with an inventory, GST invoice and storage if needed.'],
                ['Do you pick up from Firozpur city as well as the cantonment?', 'Yes. We cover both, along with the villages around Firozpur.'],
            ],
        ],
    ],
    'routes' => [
        ['Chandigarh / Mohali', '1 day'],
        ['Delhi NCR', '1–2 days'],
        ['Jammu', '1 day'],
        ['Jaipur', '2–3 days'],
        ['Lucknow', '2–3 days'],
        ['Ahmedabad', '3–4 days'],
        ['Mumbai / Pune', '4–6 days'],
        ['Kolkata', '5–6 days'],
        ['Hyderabad', '5–6 days'],
        ['Bengaluru / Chennai', '6–7 days'],
    ],
    'quick' => ['Delhi NCR', 'one to two days'],
    'car_to' => 'Delhi NCR, Chandigarh, Jaipur, Mumbai, Bengaluru',
    'faqs' => [
        ['Which cities in Punjab do you serve?', 'We pick up from every district of Punjab, including Amritsar, Ludhiana, Jalandhar, Patiala, Bathinda, Pathankot, Hoshiarpur, Moga, Firozpur and Sangrur, along with the towns and villages around them.'],
        ['How much do packers and movers charge in Punjab?', 'The cost depends on how much you are moving, the distance and the type of vehicle needed. Share your pickup and drop city on our quote page or call ' . SITE_PHONE_DISPLAY . ' and we will give you a clear estimate, free of charge.'],
        ['Do you transport cars and bikes from Punjab to other states?', 'Yes. We move cars by closed or open carrier and bikes in proper packing from any Punjab city to all major cities in India, with transit insurance.'],
        ['How long does shifting from Punjab to Delhi NCR take?', 'Moves from most Punjab cities to Delhi NCR are usually delivered in one to two days. Long routes like Mumbai, Bengaluru or Kolkata typically take 5–7 days.'],
        ['Do you handle defence and government transfer moves?', 'Yes. We regularly move families from cantonments such as Amritsar, Jalandhar, Pathankot, Firozpur and Bathinda, with proper packing and the paperwork needed for transfer claims.'],
    ],
];

// ---------------------------------------------------------------- Chandigarh tricity
$locations['chandigarh'] = [
    'name' => 'Chandigarh', 'hindi' => 'चंडीगढ़', 'focus' => null,
    'title' => 'Packers and Movers in Chandigarh — Mohali, Panchkula, Zirakpur',
    'desc' => 'Packers and movers in Chandigarh, Mohali, Panchkula, Zirakpur and Kharar: home shifting, office relocation, car and bike transport with insurance.',
    'keywords' => 'packers and movers in chandigarh, packers and movers chandigarh, packers and movers mohali, packers and movers panchkula, packers and movers zirakpur, car transport chandigarh, bike transport chandigarh, home shifting chandigarh',
    'hero' => 'Home shifting, office relocation, car transport and bike transport from every sector of Chandigarh, Mohali and Panchkula.',
    'heading' => 'Trusted Packers and Movers in Chandigarh Tricity',
    'intro' => [
        'Chandigarh, Mohali and Panchkula together form one of North India\'s busiest relocation markets, with government offices, IT parks, colleges and a steady flow of families moving in and out. We handle the complete move: packing with bubble wrap and cartons, careful loading, transport and unloading at your new home, with transit insurance and shipment tracking.',
        'We pick up from every sector of Chandigarh and from Mohali, Panchkula, Zirakpur, Kharar and Dera Bassi, and deliver anywhere in India.',
    ],
    'areas' => ['Sector 7-11', 'Sector 15-22', 'Sector 33-35', 'Sector 43-46', 'Manimajra', 'Industrial Area', 'IT Park', 'Daria', 'New Chandigarh', 'Mullanpur', 'Raipur Khurd', 'Mauli Jagran'],
    'cities_label' => 'Chandigarh Tricity',
    'cities_note' => 'Pick your area for local details.',
    'groups' => ['tricity' => 'Tricity & Nearby Towns'],
    'cities' => [
        'mohali' => [
            'name' => 'Mohali', 'district' => 'SAS Nagar', 'in' => 'Punjab', 'hindi' => 'मोहाली', 'group' => 'tricity',
            'about' => 'Mohali (Sahibzada Ajit Singh Nagar, or SAS Nagar) is Chandigarh\'s fast-growing neighbour in Punjab, with IT City, Quark City, the airport and many new housing societies. We handle flat and house shifting, office relocation and car and bike transport from every phase and sector of Mohali.',
            'desc' => 'Packers and movers in Mohali, Punjab: flat shifting in Phase 1-11, Sector 66-91, Aerocity and IT City, plus car and bike transport across India.',
            'areas' => ['Phase 1-11', 'Sector 66-82', 'Aerocity', 'IT City', 'Sector 70', 'Sector 91', 'Knowledge City (Sector 81)', 'Industrial Area Phase 8', 'Sohana', 'TDI City', 'Sunny Enclave'],
            'near' => ['kharar', 'zirakpur', 'panchkula', 'dera-bassi', 'new-chandigarh'],
            'local' => [
                ['Home and Flat Shifting Across Mohali\'s Phases and Sectors', 'Mohali is really two cities in one. The older phases, Phase 1 to Phase 11 around Sohana and the Industrial Area, are mostly kothis and builder floors on narrower internal roads, where we bring a smaller vehicle and shuttle goods out to the main road. The newer sectors from 66 to 91, Aerocity and IT City are high-rise societies instead, so the day is planned around a gate pass, a booked service lift and lift and floor protection, with beds and wardrobes dismantled before they reach the lift. Tell us your phase or sector and your floor when you book.'],
                ['Car Transport from Mohali', 'Mohali is well placed for vehicle carriers: the Chandigarh–Ludhiana highway runs out of the city one way, Airport Road and Zirakpur put you on the Ambala and Delhi highway the other, and Chandigarh\'s airport is on the Mohali side itself. Carriers load here for Delhi NCR, Jaipur, Mumbai, Pune, Bengaluru and Hyderabad as well as the Punjab cities. We collect the car from your society or kothi, photograph its condition and fuel level before loading, and move it on an open or a closed carrier. Bikes travel packed in foam and corrugated sheets, alone or with your household goods.'],
                ['Office, IT and Industrial Moves in Mohali', 'Along with household work, a good share of our Mohali bookings are commercial: offices in IT City and Quark City, clinics and shops in the phases, and units in the Industrial Area phases. We survey the premises first, label workstations and cartons by seat or department, pack IT equipment and servers separately, and move over a weekend or a night window so your team can log in from the new address on Monday. Machinery and racking are wrapped or crated and loaded with the right equipment, and you get the invoice and transport documents your accounts team needs.'],
                ['Student and Transfer Moves in Mohali and Kharar', 'Mohali draws people in for work and study more than most cities its size — the institutes in Knowledge City, the colleges along the Landran and Kharar road, the hospitals in Phase 6 and Sector 62, and the IT offices. A lot of those moves are part-loads rather than full houses: a bike, a mattress, a study table and a dozen cartons from a PG or a shared flat at the end of a session or a posting. We charge for the space actually used, so a small move does not pay for a full truck, and one booking can cover the bike and the cartons together.'],
                ['Mohali to Delhi NCR and Noida: Shifting Time and Planning', 'Moves from Mohali to Delhi, Gurgaon and Noida are among our most common long-distance jobs here, usually loaded in the morning and delivered within one to two days via the Ambala highway and NH-44. Most of these are job transfers, so we plan around your joining date and the society rules at the new address. Tell us the phase or sector in Mohali and the destination locality, and the supervisor will confirm a transit range after the survey.'],
            ],
            'faqs' => [
                ['Do you shift goods within Mohali, for example Phase 7 to Sector 70?', 'Yes. Local shifting inside Mohali is one of our regular jobs, from a single PG room to a 3 BHK in the new sectors. A local move is normally finished in one day, and we bring the cartons, bubble wrap and corrugated sheets with us. Where the society allows moving only in a fixed window, we plan the loading and unloading around it.'],
                ['Can you handle gate passes and service lift booking in Aerocity and the new Mohali sectors?', 'Yes. Most of the newer societies in Sector 66 to 91, Aerocity and IT City need a gate pass and a booked service lift, and some allow moves only between fixed hours. Share the society rules when you book and we plan the crew and vehicle around them, bringing lift and floor protection where the RWA asks for it.'],
                ['Do you also cover Kharar, Landran and the airport side of Mohali?', 'Yes. We pick up from Kharar, Landran, Sohana, Balongi and the villages along the Kharar and Airport roads, as well as every phase and sector of Mohali. Tell us the exact address when you book so we send a vehicle that can reach the lane.'],
                ['Do you offer bike transport service from Mohali, and how do I book it?', 'Yes. We pack the bike, collect it from your phase or sector, and send it by road to the destination city with transit insurance. Share the bike model and the drop city on the quote page or by phone, and we will confirm the pickup slot and the transit range.'],
            ],
        ],
        'panchkula' => [
            'name' => 'Panchkula', 'district' => 'Panchkula', 'in' => 'Haryana', 'hindi' => 'पंचकूला', 'group' => 'tricity',
            'about' => 'Panchkula is the Haryana side of the tricity, a planned city of sectors at the foot of the Shivaliks. We move homes, offices, cars and bikes from Panchkula, Pinjore and Kalka to anywhere in India.',
            'desc' => 'Packers and movers in Panchkula: Sector 20, MDC, Pinjore and Kalka. Home shifting, transfer moves, car and bike transport with transit insurance.',
            'areas' => ['Sector 2-12', 'Sector 15-21', 'Sector 20', 'Sector 25-28', 'MDC', 'Amravati Enclave', 'Chandimandir', 'Pinjore', 'Kalka', 'Raipur Rani', 'Industrial Area'],
            'near' => ['zirakpur', 'mohali', 'dera-bassi', 'pinjore'],
            'local' => [
                ['Home Shifting in Panchkula\'s Sectors, from Sector 20 to MDC', 'Panchkula is a planned city, so most of it is straightforward to move in: in Sector 2 to Sector 12 and Sector 15 to Sector 21 the roads are wide and a full truck can usually stand at the gate, which keeps loading quick. Sector 20 and Sector 21 have a lot of builder floors, where the staircase matters more than the distance does. The MDC sectors on the slope towards the Shivaliks and the older lanes near the Industrial Area suit a smaller vehicle instead. Tell us your sector and floor when you book and we size the crew to match.'],
                ['Defence and Government Transfer Moves from Panchkula', 'Panchkula has a large share of Haryana government offices and sits next to the Chandimandir cantonment, so postings and transfers are a steady part of our work here. A transfer move usually comes with short notice and a claim to file afterwards, so we pack with proper material, make an inventory, label cartons room by room and hand you a GST invoice along with the transport documents your office needs for reimbursement. If the new quarter has not been allotted yet, goods can be held in storage for a period instead of being delivered twice.'],
                ['Car Transport from Panchkula', 'Panchkula sits at the Himachal end of the tricity, with the Zirakpur highway on one side and the Kalka–Shimla road on the other, so carriers are easy to arrange in both directions. We collect the car from your sector, photograph its condition and fuel level before loading, and move it on an open or a closed carrier depending on what you choose. Bikes are wrapped in foam, bubble wrap and corrugated sheets and sent as a road parcel, on their own or along with your household goods in the same booking.'],
                ['Panchkula, Pinjore and Kalka to Shimla, Delhi and Beyond', 'From Panchkula the busiest runs are into Chandigarh and Mohali, down the highway to Ambala and Delhi NCR, and up the hill road through Pinjore and Kalka towards Kasauli, Solan and Shimla. Tricity moves are normally loaded and delivered the same day. Hill destinations depend less on distance than on the road itself: we confirm what size of vehicle can reach the new address before quoting, and transfer goods to a smaller vehicle for the last stretch when that is what the lane allows. Pinjore, Kalka and the villages around them are covered the same way as the city sectors.'],
                ['Packers and Movers Near Panchkula: Raipur Rani, Morni Road and Industrial Area', 'If you are searching for packers and movers near Panchkula, Haryana, we cover the sectors as well as the villages and units around them: Raipur Rani, the Morni road, Chandimandir and the Industrial Area. Village and hill-side lanes are narrower than the sector roads, so we send a smaller vehicle for those pickups and shuttle the goods to the main truck. A short survey, in person or by video, settles the vehicle and crew.'],
            ],
            'faqs' => [
                ['Do you cover Pinjore, Kalka and the rest of Panchkula district?', 'Yes. Along with every sector of Panchkula we pick up from Pinjore, Kalka, Chandimandir, Barwala and Raipur Rani, and from the villages on the Morni road. A village or hill address is arranged the same way as a city one — tell us the exact location so we send a vehicle that can reach the lane.'],
                ['Can you shift a builder floor in Sector 20 Panchkula without a lift?', 'Yes, and a lot of our Panchkula work is exactly that. Builder floors in Sector 20, Sector 21 and the MDC sectors usually mean carrying everything down a staircase, so we send extra hands rather than rushing it, dismantle beds and wardrobes upstairs, and wrap furniture edges before anything moves. Mention the floor when you book so the crew size and timing are right.'],
                ['How long does a move from Panchkula to Shimla, Solan or Kasauli take?', 'The hill routes from Panchkula are short in kilometres but slow in practice. Most are loaded one day and delivered the next, depending on the road and on whether the new address needs a smaller vehicle for the final climb. We check that before quoting rather than after loading.'],
                ['What decides the price of packers and movers in Panchkula?', 'The price depends on the volume of goods, the distance, the floor and lift access, and whether packing material and loading are needed. We do not quote a flat list price because no two homes are the same; after a short survey you get a written quote for your move.'],
            ],
        ],
        'zirakpur' => [
            'name' => 'Zirakpur', 'district' => 'SAS Nagar', 'in' => 'Punjab', 'hindi' => 'ज़ीरकपुर', 'group' => 'tricity',
            'about' => 'Zirakpur sits at the junction of the Chandigarh, Ambala and Patiala highways and is full of new apartment societies. We handle flat shifting, car and bike transport from Zirakpur, including VIP Road, Peer Muchalla and Dhakoli.',
            'desc' => 'Packers and movers in Zirakpur, Punjab: VIP Road, Dhakoli, Peer Muchalla and Baltana. Flat shifting, car and bike transport, with transit insurance.',
            'areas' => ['VIP Road', 'Peer Muchalla', 'Dhakoli', 'Baltana', 'Lohgarh', 'Bhabat', 'Singhpura', 'Bishanpura', 'Patiala Road', 'Ambala Road'],
            'near' => ['mohali', 'panchkula', 'dera-bassi', 'pinjore'],
            'local' => [
                ['Flat Shifting in Zirakpur\'s Societies — VIP Road, Dhakoli and Peer Muchalla', 'Zirakpur is mostly apartments, and that shapes every move here. The towers along VIP Road, Dhakoli, Peer Muchalla and Baltana need a gate pass, a booked service lift and sometimes a fixed moving window, so we plan the day around the society rather than around the distance. Beds, wardrobes and wall-mounted TVs come apart upstairs, lift and floor protection goes in where the RWA asks for it, and cartons are labelled room by room. The older lanes in Bhabat and on the Patiala Road side are tighter, and there a smaller vehicle shuttles goods out to the main road.'],
                ['Car Transport from Zirakpur', 'Zirakpur is a highway junction — the Ambala and Delhi highway, the Patiala road and the Panchkula–Kalka road all meet here — so carriers pass through constantly and loading needs no detour. We collect the car from your society or house in Zirakpur, photograph its condition and fuel level before it goes on the carrier, and move it on an open or a closed carrier. Bikes are packed with foam and corrugated sheets and can travel on their own or with your household goods in a single booking, which costs less than booking them separately later.'],
                ['Why People Keep Moving In and Out of Zirakpur', 'Zirakpur has grown into the affordable flat market for the whole tricity: people work in Chandigarh, Mohali or Panchkula, or fly out of the airport nearby, and live here instead. That means a lot of short, frequent moves — a 1 BHK or 2 BHK changing society, a rented flat at the end of a lease, a family finally moving into their own place a sector away. These are usually finished in a single day and charged on the space actually used, not on a full truck. Zirakpur mein flat se flat shift karna ho to aksar usi din ho jata hai.'],
                ['Zirakpur to Delhi NCR, Punjab and the Hills', 'From Zirakpur the busiest routes are down the highway to Ambala and Delhi NCR, west to Patiala, Ludhiana and Jalandhar, and up through Panchkula and Kalka towards Solan, Kasauli and Shimla. Short runs into Chandigarh, Mohali, Panchkula and Dera Bassi are normally loaded and delivered the same day. Longer routes — Jaipur, Lucknow, Mumbai, Pune, Bengaluru and Hyderabad — are quoted with an estimated transit window rather than a promise, and you can follow the shipment with your Bilty (LR) number on our tracking page.'],
                ['Bike Transport Service from Zirakpur', 'Yes, you can send a bike from Zirakpur without riding it or booking a train parcel yourself. We collect it from VIP Road, Dhakoli, Peer Muchalla or Baltana, wrap and secure it, and send it by road to the destination city. Drain-fuel and key handover rules are explained at booking, and the bike travels with transit insurance. Many people moving to Delhi NCR, Bangalore or Pune from the tricity send the bike this way alongside their household goods.'],
            ],
            'faqs' => [
                ['Can you shift a 1 BHK or 2 BHK flat within Zirakpur, say Dhakoli to VIP Road?', 'Yes, and that is one of our most common bookings here. A flat-to-flat move inside Zirakpur is normally packed, moved and unloaded on the same day, and you pay for the space and labour actually used rather than for a full truck. We bring the cartons, bubble wrap and corrugated sheets with us and work around the lift slot your society gives us.'],
                ['How quickly can you reach Zirakpur for a survey?', 'The tricity is compact, so a supervisor can usually come to your flat the same day or the next — which is what most people want when they search for packers and movers near me in Zirakpur. For a small part-load such as a bike or a few cartons, a phone call with a clear list is normally enough for a written quotation without a visit.'],
                ['Do you pick up from Peer Muchalla, Baltana and the Panchkula-side societies?', 'Yes. We cover all of Zirakpur including VIP Road, Dhakoli, Peer Muchalla, Baltana, Lohgarh, Bhabat and Singhpura, along with the towns next to it such as Dera Bassi and Lalru. Share your society name and floor when you book so the crew and vehicle are the right size.'],
                ['Do you handle packers and movers near Zirakpur on the Patiala and Ambala road side?', 'Yes. We cover the Patiala road and Ambala road sides, including Lohgarh, Bhabat and Singhpura, as well as VIP Road and Dhakoli. Give us the society or street name and we will plan the vehicle and crew for it.'],
            ],
        ],
        'pinjore' => [
            'name' => 'Pinjore', 'district' => 'Panchkula', 'hindi' => 'पिंजौर', 'group' => 'tricity', 'in' => 'Haryana',
            'about' => 'Pinjore, known for the Yadavindra Gardens, sits on the Kalka–Shimla road at the foot of the Shivaliks in Panchkula district. We move homes, cars and bikes from Pinjore and Kalka to the tricity, the hills and every major city in India.',
            'near' => ['panchkula', 'zirakpur'],
            'local' => [
                ['Home Shifting in Pinjore and Kalka', 'Pinjore has a mix of new housing on the Panchkula side and older homes in the town and villages towards Kalka. We load directly where a truck can reach and use a smaller vehicle on narrow or sloping lanes, packing furniture and fragile items properly.'],
                ['Pinjore to the Tricity and the Hills', 'Pinjore is a short drive from Panchkula and Chandigarh, so tricity moves are usually same-day jobs. Moves up the hill road towards Kasauli, Solan and Shimla are planned after checking what size of vehicle can reach the new address.'],
            ],
            'faqs' => [
                ['Can you move goods from Pinjore to Shimla or Solan?', 'Yes. We check the road to the new address first and use a smaller vehicle for the last stretch if needed.'],
                ['How long does a move from Pinjore to Chandigarh take?', 'Pinjore to Chandigarh is a short run and is usually done the same day.'],
            ],
        ],
        'new-chandigarh' => [
            'name' => 'New Chandigarh', 'district' => 'SAS Nagar', 'hindi' => 'न्यू चंडीगढ़', 'group' => 'tricity', 'in' => 'Punjab',
            'about' => 'New Chandigarh (Mullanpur) is a fast-growing township just north-west of Chandigarh in Mohali district, with new housing projects, a medical city and the new cricket stadium. We move flats, cars and bikes from New Chandigarh to anywhere in India.',
            'near' => ['mohali', 'kharar', 'panchkula'],
            'local' => [
                ['Moving Into New Chandigarh\'s New Towers', 'Most moves into New Chandigarh are into newly finished towers and townships, where possession dates and society move-in rules matter. We plan around the gate pass and lift slot, protect the lift and floors, and can hold your goods in storage if the flat is not ready on the day your old one must be vacated.'],
                ['New Chandigarh to the Tricity and Beyond', 'Moves between New Chandigarh, Chandigarh, Mohali and Kharar are short runs, usually done the same day. Cars and bikes travel on carriers or with your household goods to Delhi NCR, Punjab and every major city.'],
            ],
            'faqs' => [
                ['Can you store my goods until my New Chandigarh flat is ready?', 'Yes. We pack and list your goods, store them and deliver when you get possession.'],
                ['Do you handle society gate passes and lift booking in New Chandigarh?', 'Yes. Share the society rules when you book and we plan the move around them.'],
            ],
        ],
        'kharar' => [
            'name' => 'Kharar', 'district' => 'SAS Nagar', 'in' => 'Punjab', 'hindi' => 'खरड़', 'group' => 'tricity',
            'about' => 'Kharar is a growing town next to Mohali on the Ropar road, popular with students and young families. We provide home shifting and car and bike transport from Kharar and Landran with doorstep pickup.',
            'near' => ['mohali', 'zirakpur', 'new-chandigarh'],
            'areas' => ['Sunny Enclave', 'Landran Road', 'Ropar Road', 'Kharar Town'],
            'local' => [
                ['Flat Shifting in Kharar\'s New Societies', 'Kharar has filled up with new apartment societies along the Kharar–Landran road and the highway towards Ropar, popular with young families and students. Society moves need a gate pass and lift booking, so we plan the day around them, dismantle beds and wardrobes upstairs and label cartons by room.'],
                ['Student Moves near Chandigarh University', 'With Chandigarh University and other colleges nearby, Kharar has thousands of students in PGs and shared flats. End-of-session moves are usually a bike and a few cartons, booked as a part-load so you pay only for the space used, and delivered to any state.'],
            ],
            'faqs' => [
                ['Can you send my bike and luggage home from a PG in Kharar?', 'Yes. Bikes are packed and can travel with your cartons in one part-load booking to any city in India.'],
                ['How long does a move from Kharar to Mohali or Chandigarh take?', 'Kharar to Mohali or Chandigarh is a short run and is usually finished the same day.'],
            ],
        ],
        'dera-bassi' => [
            'name' => 'Dera Bassi', 'district' => 'SAS Nagar', 'in' => 'Punjab', 'hindi' => 'डेरा बस्सी', 'group' => 'tricity',
            'about' => 'Dera Bassi is an industrial town on the Chandigarh–Ambala highway. We move households, factory goods, cars and bikes from Dera Bassi and Lalru to all over India.',
            'near' => ['zirakpur', 'panchkula', 'mohali'],
            'local' => [
                ['Factory and Warehouse Moves in Dera Bassi and Lalru', 'Dera Bassi and Lalru have a large industrial belt along the Chandigarh–Ambala highway, with pharma, chemical and engineering units and many warehouses. We move machinery, racks and stock, wrapped or crated and loaded with suitable equipment, and plan around your working hours.'],
                ['Home Shifting in Dera Bassi', 'New societies have come up around Dera Bassi for people working in the tricity and the industrial belt. We handle flat moves with gate pass and lift planning, and local moves to Zirakpur, Chandigarh and Mohali are usually same-day jobs.'],
            ],
            'faqs' => [
                ['Do you move factory goods from Dera Bassi or Lalru?', 'Yes. We survey the unit, wrap or crate machinery and load it with the right equipment.'],
                ['How long does a move from Dera Bassi to Zirakpur take?', 'Dera Bassi to Zirakpur is a short run and is usually done the same day.'],
            ],
        ],
    ],
    'routes' => [
        ['Delhi NCR', '1 day'],
        ['Ludhiana / Amritsar', '1 day'],
        ['Shimla / Manali', '1–2 days'],
        ['Dehradun', '1 day'],
        ['Jaipur', '1–2 days'],
        ['Lucknow', '2–3 days'],
        ['Mumbai / Pune', '4–5 days'],
        ['Kolkata', '4–5 days'],
        ['Hyderabad', '4–5 days'],
        ['Bengaluru / Chennai', '5–7 days'],
    ],
    'quick' => ['Delhi NCR', 'about one day'],
    'car_to' => 'Delhi NCR, Jaipur, Mumbai, Pune, Bengaluru',
    'faqs' => [
        ['Do you cover Mohali and Panchkula as well as Chandigarh?', 'Yes. We pick up from every sector of Chandigarh and from Mohali, Panchkula, Zirakpur, Kharar and Dera Bassi.'],
        ['How much do packers and movers charge in Chandigarh?', 'The cost depends on how much you are moving, the distance and the type of vehicle needed. Share your pickup and drop city on our quote page or call ' . SITE_PHONE_DISPLAY . ' and we will give you a clear estimate, free of charge.'],
        ['Do you transport cars and bikes from Chandigarh?', 'Yes. We move cars by closed or open carrier and bikes in proper packing from Chandigarh to all major cities in India, with transit insurance.'],
        ['How long does shifting from Chandigarh to Delhi take?', 'Moves from Chandigarh to Delhi NCR are usually delivered in about one day. Long routes like Mumbai, Bengaluru or Kolkata typically take 4–7 days.'],
        ['Is my household goods shifting insured?', 'Yes, transit insurance is available for every move, and our team packs fragile items such as glassware, TVs and furniture with proper material.'],
    ],
];

// ---------------------------------------------------------------- Goa
$locations['goa'] = [
    'name' => 'Goa', 'hindi' => 'गोवा', 'focus' => null,
    'title' => 'Packers and Movers in Goa — Panaji, Margao, Vasco, Mapusa',
    'desc' => 'Packers and movers in Goa: Panaji, Margao, Vasco da Gama, Mapusa, Ponda and all of North and South Goa — home shifting, car and bike transport.',
    'keywords' => 'packers and movers in goa, packers and movers goa, packers and movers panaji, packers and movers margao, packers and movers vasco, car transport goa, bike transport goa, home shifting goa',
    'hero' => 'Home shifting, office relocation, car transport and bike transport from anywhere in North and South Goa.',
    'heading' => 'Trusted Packers and Movers in Goa',
    'intro' => [
        'Goa is one of our operational hubs. We move homes, villas, offices, cars and bikes from every part of North and South Goa, from Panaji, Porvorim and Mapusa to Margao, Vasco and Ponda. Our team uses moisture-safe packing for Goa\'s humid climate, loads carefully and delivers to your new address anywhere in India, with transit insurance and shipment tracking.',
        'Whether you are relocating for work, moving out of a holiday home or sending a car or bike back to your home state, we handle the complete move.',
    ],
    'cities_label' => 'Cities in Goa',
    'cities_note' => 'Pick your town for local details. Villages and beach areas around each town are covered too.',
    'groups' => ['north' => 'North Goa', 'south' => 'South Goa'],
    'cities' => [
        'panaji' => [
            'name' => 'Panaji', 'district' => 'North Goa', 'hindi' => 'पणजी', 'group' => 'north',
            'about' => 'Panaji (Panjim) is Goa\'s capital on the Mandovi river. We handle flat and house shifting, office relocation and car and bike transport from Panaji, Miramar, Dona Paula and Altinho to anywhere in India.',
            'areas' => ['Miramar', 'Dona Paula', 'Altinho', 'Fontainhas', 'Campal', 'Caranzalem', 'Taleigao', 'Merces', 'Ribandar'],
            'near' => ['porvorim', 'mapusa', 'old-goa', 'ponda', 'vasco-da-gama'],
            'desc' => 'Packers and movers in Panaji (Panjim): flat shifting in Miramar, Dona Paula and Taleigao, office moves, monsoon-safe packing, car and bike transport.',
            'local' => [
                ['Flat and House Shifting in Panaji', 'Panaji has apartment buildings in Miramar, Campal, Caranzalem and Taleigao, older homes in Fontainhas and Altinho with steep, narrow lanes, and bungalows towards Dona Paula. We plan lift slots in the buildings and use a smaller vehicle and extra hands in the old quarters.'],
                ['Office Relocation in Panaji', 'As Goa\'s capital, Panaji has many government offices, businesses and the Patto business district. We plan office moves for evenings or weekends, label workstations and IT equipment by seat, and set everything up so work can restart quickly.'],
                ['Monsoon-Safe Packing and Moves Out of Goa', 'Goa\'s monsoon is heavy, so we wrap furniture in plastic sheeting and stretch film and seal cartons. From Panaji goods go across Goa in a day, and to Mumbai, Pune, Bengaluru and the rest of India with a tracked Bilty (LR) number.'],
            ],
            'faqs' => [
                ['Can you move a house in Fontainhas or Altinho with narrow lanes?', 'Yes. We bring a smaller vehicle and extra hands to carry goods out to where the truck can wait.'],
                ['Do you move offices in Panaji?', 'Yes. We plan office moves outside working hours and label everything by desk.'],
                ['Do you do local shifting in Panjim?', 'Yes. Local shifting within Panjim, from Miramar or Campal to Taleigao, Dona Paula or Porvorim, is usually finished the same day with monsoon-safe packing.'],
            ],
        ],
        'porvorim' => [
            'name' => 'Porvorim', 'district' => 'North Goa', 'hindi' => 'पोरवोरिम', 'group' => 'north',
            'about' => 'Porvorim is a residential hub just across the Mandovi from Panaji, home to the Goa Legislative Assembly. We move apartments and houses, cars and bikes from Porvorim, Alto Porvorim and Sangolda.',
            'near' => ['panaji', 'mapusa', 'calangute'],
            'local' => [
                ['Apartment and House Shifting in Porvorim', 'Porvorim, across the Mandovi from Panaji, is mostly apartment complexes and independent houses on sloping lanes. We plan around society rules and lift access in the complexes, and use a smaller vehicle where the lane to a house is narrow.'],
                ['Monsoon-Safe Packing in Porvorim', 'Goa\'s monsoon is heavy, so we wrap furniture in plastic sheeting and stretch film and seal cartons so goods stay dry on the way. Local moves to Panaji, Mapusa or Calangute are usually same-day jobs.'],
            ],
            'faqs' => [
                ['Can you shift a flat in Porvorim during the monsoon?', 'Yes. We use plastic sheeting, stretch wrap and sealed cartons so everything stays dry.'],
                ['How long does a move from Porvorim to Panaji take?', 'Porvorim to Panaji is a short run and is usually done the same day.'],
            ],
        ],
        'mapusa' => [
            'name' => 'Mapusa', 'district' => 'North Goa', 'hindi' => 'म्हापसा', 'group' => 'north',
            'about' => 'Mapusa is North Goa\'s main market town, close to the Mopa airport road. We handle home shifting and car and bike transport from Mapusa and nearby villages such as Assagao, Siolim and Aldona.',
            'near' => ['porvorim', 'calangute', 'panaji'],
            'areas' => ['Mapusa Market', 'Moira', 'Assagao', 'Siolim', 'Aldona', 'Parra', 'Colvale', 'Anjuna'],
            'local' => [
                ['Home Shifting in Mapusa and Bardez', 'Mapusa is the market town of Bardez, and many of our bookings come from the villages around it as well as the town. We check the approach lane, pack furniture and fragile items properly, and protect everything against moisture.'],
                ['Mapusa to the Rest of Goa and India', 'From Mapusa goods go across North Goa, to Panaji and South Goa, and out of Goa towards Mumbai, Pune, Bengaluru and beyond. Cars and bikes travel with your household goods or on their own carrier.'],
                ['Packers and Movers in Mapusa: Moira, Assagao, Siolim and Aldona', 'Packers and movers near Mapusa cover the town and the villages around it, such as Moira, Assagao, Siolim, Aldona and Parra. Many houses here sit on narrow village roads, so we ask for the lane and a landmark before sending a vehicle, and use a smaller vehicle for the last stretch when a truck cannot reach the gate. Furniture and electronics are packed against Goa\'s humidity, and a local move across Bardez is usually finished in a day.'],
            ],
            'faqs' => [
                ['Do you pick up from villages around Mapusa?', 'Yes. Share the village and the lane to the house so we send the right vehicle.'],
                ['Can you send my car from Mapusa to Mumbai or Bengaluru?', 'Yes. Cars go on an open or closed carrier with doorstep pickup and a condition report.'],
                ['Are packers and movers in Mapusa available for a small move?', 'Yes. We handle a single room, a flat or a full house. Share the inventory and the pickup village, and we plan the vehicle and crew for it.'],
            ],
        ],
        'calangute' => [
            'name' => 'Calangute', 'district' => 'North Goa', 'hindi' => 'कलंगुट', 'group' => 'north',
            'about' => 'Calangute and the coastal belt from Candolim to Baga are full of villas, holiday homes and rented flats. We move household goods, furniture and vehicles from Calangute, Candolim, Baga, Anjuna and Arpora.',
            'near' => ['mapusa', 'porvorim', 'panaji'],
            'local' => [
                ['Villa, Holiday Home and Rental Moves', 'The coastal belt from Candolim to Calangute and Baga is full of villas, holiday homes and rented flats, and moves here are often owners setting up or closing a home, or tenants moving at the end of a lease. We pack furniture, electronics and décor carefully and protect them against coastal humidity.'],
                ['Cars, Bikes and Moves Out of Goa', 'Many people who spend a season in Goa send a car or bike back home afterwards. We move vehicles from Calangute on carriers to Mumbai, Pune, Bengaluru, Delhi NCR and anywhere in India, with or without household goods.'],
            ],
            'faqs' => [
                ['Can you pack and move a villa in Calangute or Candolim?', 'Yes. We survey the villa, pack furniture and décor properly and plan the move around access to the property.'],
                ['Can I send a bike from Goa to another state?', 'Yes. Bikes are packed and sent as a parcel or with your household goods to any city.'],
            ],
        ],
        'old-goa' => [
            'name' => 'Old Goa', 'district' => 'North Goa', 'hindi' => 'ओल्ड गोवा', 'group' => 'north',
            'about' => 'Old Goa, Corlim and Kadamba Plateau lie east of Panaji on the way to Ponda. We provide doorstep packing, home shifting and car and bike transport from Old Goa and the surrounding villages.',
            'near' => ['panaji', 'ponda'],
            'areas' => ['Old Goa', 'Corlim', 'Kadamba Plateau', 'Goa Velha'],
            'local' => [
                ['Home Shifting in Old Goa, Corlim and Kadamba Plateau', 'Between Panaji and Ponda, Old Goa, Corlim and the Kadamba Plateau have a mix of new housing and older homes. We pack properly against Goa\'s humidity and plan the vehicle for each lane.'],
                ['Routes from Old Goa', 'From Old Goa, local moves to Panaji, Ponda and Porvorim are usually same-day jobs, and goods go out of Goa to Mumbai, Pune, Bengaluru and every major city.'],
            ],
            'faqs' => [
                ['Do you cover Kadamba Plateau and Corlim?', 'Yes. We pick up from every part of Old Goa, Corlim and the plateau.'],
                ['How long does a move from Old Goa to Panaji take?', 'Old Goa to Panaji is a short run and is usually done the same day.'],
            ],
        ],
        'margao' => [
            'name' => 'Margao', 'district' => 'South Goa', 'hindi' => 'मडगांव', 'group' => 'south',
            'about' => 'Margao (Madgaon) is South Goa\'s largest town and commercial centre, with the main Konkan Railway station. We move homes, offices, cars and bikes from Margao, Fatorda, Navelim and Benaulim to anywhere in India.',
            'areas' => ['Fatorda', 'Navelim', 'Aquem', 'Borda', 'Gogol', 'Benaulim', 'Colva', 'Nuvem'],
            'near' => ['vasco-da-gama', 'ponda', 'canacona'],
            'desc' => 'Packers and movers in Margao (Madgaon): home shifting in Fatorda, Navelim and Aquem, office moves, monsoon-safe packing, car and bike transport.',
            'local' => [
                ['Home Shifting in Margao, Fatorda and Navelim', 'Margao has apartment buildings around Fatorda and the town centre and houses in Navelim, Aquem, Borda and the villages of Salcete. We plan lift slots in the buildings and the right vehicle for each lane, with monsoon-safe packing for every move.'],
                ['Office and Shop Moves in Margao', 'As South Goa\'s commercial centre, Margao has many shops, showrooms and offices. We pack stock with a list and plan moves outside your working hours.'],
                ['Routes from Margao', 'Margao is on the Konkan Railway and the main highway, so goods go easily to the rest of Goa and out to Mumbai, Pune, Bengaluru and Mangaluru. Cars and bikes go on carriers or with your household goods.'],
            ],
            'faqs' => [
                ['Do you cover Navelim, Aquem and the Salcete villages?', 'Yes. We pick up from every part of Margao and the villages around it.'],
                ['Can you send a car from Margao to Bengaluru?', 'Yes. Cars go on an open or closed carrier with doorstep pickup and a condition report.'],
            ],
        ],
        'vasco-da-gama' => [
            'name' => 'Vasco da Gama', 'district' => 'South Goa', 'hindi' => 'वास्को द गामा', 'group' => 'south',
            'about' => 'Vasco da Gama is Goa\'s port town, near Dabolim airport and the naval base. We handle transfer moves, home shifting and car and bike transport from Vasco, Dabolim, Bogmalo and Chicalim.',
            'near' => ['margao', 'panaji', 'ponda'],
            'local' => [
                ['Naval and Transfer Moves from Vasco', 'Vasco is home to the naval base and port, so postings and transfers are a big part of our work here. We pack with proper material, make an inventory and give a GST invoice for claims, and can store goods if the next quarter is not ready.'],
                ['Home Shifting in Vasco and Mormugao', 'We move flats and houses across Vasco, Mormugao and the Dabolim side, with monsoon-safe packing, and deliver locally in Goa or out to Mumbai, Bengaluru and the rest of India.'],
            ],
            'faqs' => [
                ['Do you handle naval transfer moves from Vasco?', 'Yes. Transfer moves come with an inventory, a GST invoice and storage if needed.'],
                ['Can you send a car from Vasco to another state?', 'Yes. Cars go on a carrier with doorstep pickup and a condition report.'],
            ],
        ],
        'ponda' => [
            'name' => 'Ponda', 'district' => 'South Goa', 'hindi' => 'फोंडा', 'group' => 'south',
            'about' => 'Ponda is central Goa\'s main town, known for its temples and industrial estates. We pick up household and commercial goods, cars and bikes from Ponda and the villages around it.',
            'near' => ['margao', 'old-goa', 'panaji', 'vasco-da-gama'],
            'local' => [
                ['Home and Commercial Moves in Ponda', 'Ponda is central Goa\'s main town, with homes spread across hilly lanes and industrial estates nearby. We move family homes with the right vehicle for each lane, and shift machinery and stock from the industrial units, wrapped or crated.'],
                ['Routes from Ponda', 'From Ponda local moves reach Panaji and Margao easily, and goods go out of Goa towards Belagavi, Bengaluru, Pune and Mumbai. Cars and bikes travel with your household goods or on their own.'],
            ],
            'faqs' => [
                ['Do you move factory goods from Ponda\'s industrial estates?', 'Yes. We wrap or crate machinery and stock and load it with the right equipment.'],
                ['How long does a move from Ponda to Margao take?', 'Ponda to Margao is a short run and is usually done the same day.'],
            ],
        ],
        'canacona' => [
            'name' => 'Canacona', 'district' => 'South Goa', 'hindi' => 'काणकोण', 'group' => 'south',
            'about' => 'Canacona is Goa\'s southernmost taluka, home to Palolem and Agonda beaches. We arrange home and villa shifting and car and bike transport from Canacona, Chaudi and Palolem.',
            'near' => ['margao'],
            'local' => [
                ['Home and Villa Shifting in Canacona', 'Canacona, Goa\'s southernmost taluka, includes Chaudi and the beach villages of Palolem and Agonda. Many moves here are villas and guest houses opening or closing, and village homes reached by narrow roads, so we check access before sending a vehicle and pack against humidity.'],
                ['Routes from Canacona', 'From Canacona goods go north to Margao and the rest of Goa, and south towards Karwar and Karnataka, as well as to Mumbai, Bengaluru and anywhere in India.'],
            ],
            'faqs' => [
                ['Can you move a guest house or villa in Palolem or Agonda?', 'Yes. We survey access to the property, pack furniture properly and plan the vehicle size.'],
                ['Do you deliver from Canacona to Karnataka?', 'Yes. We deliver to every city in Karnataka and the rest of India.'],
            ],
        ],
    ],
    'routes' => [
        ['Mumbai', '1–2 days'],
        ['Pune', '1–2 days'],
        ['Bengaluru', '1–2 days'],
        ['Hyderabad', '2–3 days'],
        ['Kochi', '2–3 days'],
        ['Chennai', '2–3 days'],
        ['Ahmedabad', '2–3 days'],
        ['Delhi NCR', '4–5 days'],
        ['Chandigarh / Punjab', '5–6 days'],
        ['Kolkata', '5–6 days'],
    ],
    'quick' => ['Mumbai', 'one to two days'],
    'car_to' => 'Mumbai, Pune, Bengaluru, Hyderabad, Delhi NCR',
    'faqs' => [
        ['Which parts of Goa do you serve?', 'We pick up from all of North and South Goa, including Panaji, Porvorim, Mapusa, Calangute, Margao, Vasco da Gama, Ponda and Canacona, along with the villages and beach areas around them.'],
        ['How much do packers and movers charge in Goa?', 'The cost depends on how much you are moving, the distance and the type of vehicle needed. Share your pickup and drop city on our quote page or call ' . SITE_PHONE_DISPLAY . ' and we will give you a clear estimate, free of charge.'],
        ['Can you send my car or bike from Goa to another state?', 'Yes. We move cars by closed or open carrier and bikes in proper packing from Goa to all major cities in India, with transit insurance and doorstep pickup.'],
        ['How long does shifting from Goa to Mumbai or Bengaluru take?', 'Moves from Goa to Mumbai, Pune or Bengaluru are usually delivered in one to two days. Delhi NCR and North India typically take 4–6 days.'],
        ['Do you protect goods from moisture during the monsoon?', 'Yes. We use plastic sheeting, stretch wrap and sealed cartons so furniture, electronics and clothes stay dry, which matters a lot during Goa\'s monsoon.'],
    ],
];

// ---------------------------------------------------------------- Mumbai
$locations['mumbai'] = [
    'name' => 'Mumbai', 'hindi' => 'मुंबई', 'focus' => null,
    'title' => 'Packers and Movers in Mumbai | Home, Office, Car & Storage',
    'desc' => 'Packers and movers in Mumbai, Thane and Navi Mumbai: home and office shifting, car and bike transport, storage and international moving, with a GST invoice.',
    'keywords' => 'packers and movers in mumbai, packers and movers mumbai, packers and movers thane, packers and movers navi mumbai, packers and movers andheri, car transport mumbai, bike transport mumbai, home shifting mumbai',
    'hero' => 'Home and office shifting, car and bike transport, storage and international moving from anywhere in Mumbai, Thane and Navi Mumbai.',
    'heading' => 'Trusted Packers and Movers in Mumbai',
    'intro' => [
        'Mumbai is one of our operational hubs. We move flats, bungalows, offices, cars and bikes from every part of the city and the Mumbai Metropolitan Region, from South Mumbai and the western suburbs to Thane, Navi Mumbai, Kalyan and Vasai-Virar. High-rise moves get extra care: lift and society permissions planned in advance, furniture dismantled and packed properly, and goods loaded safely.',
        'Our shifting services in Mumbai cover local moves within the city, domestic moves to any city in India and international relocation, and every move comes with transit insurance and shipment tracking.',
    ],
    'local' => [
        ['Home and House Shifting Across Mumbai', 'Most moves in Mumbai are flat moves, and the building matters as much as the distance. In a high-rise in Powai, Andheri or Thane the day is planned around a gate pass, a booked service lift and the society\'s permitted hours; in an older building in Dadar, Girgaon or Bandra with no lift, the crew size is set by the staircase. We pack furniture, the kitchen and fragile items in cartons with bubble wrap and corrugated sheets, dismantle beds and wardrobes so they fit the lift, and label every carton by room. Local shifting within Mumbai is usually finished in a day; domestic moves to other cities are loaded the same day and tracked to delivery.'],
        ['Office Relocation Services in Mumbai', 'We relocate offices, clinics, showrooms and shops in BKC, Lower Parel, Andheri East, Powai, Vashi and Thane\'s business districts. A supervisor surveys the premises first, then workstations, files and IT equipment are packed and labelled seat by seat so they go back in the same layout. Most commercial buildings in Mumbai allow moving only at night or on weekends, so we plan around the building\'s rules and your working hours, and the team can log in from the new address the next working day.'],
        ['Car Transport and Bike Transport from Mumbai', 'Cars leave Mumbai on open or closed carriers for Pune, Goa, Bengaluru, Hyderabad, Delhi NCR and every major city. We collect the car from your society, photograph its condition and note the fuel level before loading, and check it against the same report at delivery. Bikes and scooters are packed in foam, bubble wrap and corrugated sheets and can travel on their own or with your household goods in a single booking.'],
        ['Warehouse Storage in Mumbai', 'Mumbai flats are small and possession dates slip, so storage is often part of the plan. We keep household goods, office furniture and business stock in our Mumbai warehouse for anything from a couple of weeks between two flats to several months during a renovation or an overseas posting. Goods are packed, listed on an inventory you sign and kept until you call for them; storage is charged by volume and duration and shown in your written quotation, and we deliver from storage to any address in Mumbai or another city.'],
        ['International Packers and Movers in Mumbai', 'Along with domestic moves, we handle international relocation from Mumbai: export-grade packing and crating at your home, a detailed inventory for customs, and shipment by sea freight for a full household or air freight for smaller, urgent consignments. Tell us the destination country, the volume and your timeline, and we explain the documents needed at both ends and give you a written quotation before anything is packed. Exact transit times depend on the country, the shipping route and customs clearance, so we give them as a range for your destination.'],
        ['Packers and Movers Mumbai Charges: What You Actually Pay For', 'There is no single rate card for Mumbai, because the price depends on the volume of goods, the floor and lift at both ends, the packing needed, the distance and whether a car, bike or storage is included. An affordable move does not have to be a careless one: a small move is not charged as a full truck, part-loads going to the same city share a vehicle, and you pay only for the packing material actually used. You get a free written quotation that lists packing, labour, transport and insurance separately, so nothing is added on shifting day.'],
        ['A Registered Company, Not a Broker', 'Many people searching for packers and movers near me in Mumbai end up with a middleman who passes the job to whoever is cheapest. We are a GST-registered company with our own offices and hubs, so you get a GST invoice, a written quotation before booking, transit insurance and a Bilty (LR) number you can track. Ask for these from any mover you compare us with.'],
    ],
    'cities_label' => 'Areas in Mumbai & MMR',
    'cities_note' => 'Pick your area for local details.',
    'groups' => [
        'west' => 'Western Suburbs',
        'central' => 'Central & Harbour',
        'mmr' => 'Thane, Navi Mumbai & MMR',
    ],
    'cities' => [
        'andheri' => [
            'name' => 'Andheri', 'district' => '', 'hindi' => 'अंधेरी', 'group' => 'west', 'in' => 'Mumbai',
            'about' => 'Andheri is one of Mumbai\'s busiest suburbs, close to both airports, SEEPZ and the Marol and Chakala business districts. We handle flat shifting, office relocation and car and bike transport from Andheri East and West, Lokhandwala, Versova and JB Nagar.',
            'desc' => 'Packers and movers in Andheri, Mumbai: flat shifting in Andheri West, Lokhandwala and Andheri East, office moves in Marol and Chakala, car and bike transport.',
            'areas' => ['Andheri East', 'Andheri West', 'Lokhandwala', 'Versova', 'Oshiwara', 'Four Bungalows', 'DN Nagar', 'Marol', 'Chakala', 'JB Nagar', 'Saki Naka', 'MIDC Andheri', 'Jogeshwari West'],
            'near' => ['goregaon', 'bandra', 'powai', 'borivali', 'kandivali'],
            'local' => [
                ['Flat Shifting in Andheri West and Lokhandwala', 'Andheri West is almost entirely apartment buildings, from the towers of Lokhandwala, Oshiwara and Versova to older housing societies around Four Bungalows and DN Nagar. Most of them need a gate pass and a booked service lift, and many allow moving only in a fixed window, so we plan the day around the society\'s rules. Beds and wardrobes are dismantled upstairs, lift and floor protection goes in where the committee asks for it, and in the narrow lanes off SV Road and Link Road a smaller vehicle shuttles goods out to the truck.'],
                ['Office Relocation in Andheri East, Marol and Chakala', 'Andheri East is one of Mumbai\'s biggest office districts, with SEEPZ, MIDC Andheri, Marol, Chakala and the commercial buildings around Saki Naka and the airport. Office moves here are usually done at night or over a weekend because buildings restrict daytime goods lifts. We survey the floor first, label workstations and cartons seat by seat, pack IT equipment separately, and set everything up at the new address so your team can start the next working day.'],
                ['Car and Bike Transport from Andheri', 'With the Western Express Highway, SV Road and Link Road all running through it, Andheri is easy for car carriers to reach. We collect the car from your society parking, photograph its condition and fuel level before loading, and deliver it to Pune, Goa, Bengaluru, Delhi NCR or any other city on an open or closed carrier. Bikes travel packed in foam and corrugated sheets, either alone or together with your household goods.'],
                ['Andheri to Pune, Bengaluru and the Rest of India', 'Andheri has a large population of people who move for work, so a lot of our bookings here are outstation moves: Pune is usually about a day by road, Bengaluru and Hyderabad two to three days, and Delhi NCR three to four. We also handle local shifting from Andheri to Jogeshwari, Goregaon, Powai, Bandra and the rest of Mumbai, which is normally finished the same day.'],
            ],
            'faqs' => [
                ['Can you shift a flat within Andheri, for example Lokhandwala to Andheri East?', 'Yes. Local moves inside Andheri and to neighbouring areas like Jogeshwari West, Goregaon and Versova are among our most common bookings, and are usually packed, moved and unloaded the same day. Tell us the society rules at both ends so the lift slots are booked in advance.'],
                ['Do you move offices in SEEPZ, MIDC and Marol at night?', 'Yes. Most office buildings in Andheri East allow goods movement only after hours or at weekends, so we plan the move for that window and bring the crew size needed to finish it in one go.'],
                ['Can you pick up from Jogeshwari West and Oshiwara too?', 'Yes. We cover all of Andheri East and West along with Jogeshwari West, Oshiwara, Versova and Juhu. Share the building name and floor when you book so we send the right vehicle for the lane.'],
            ],
        ],
        'bandra' => [
            'name' => 'Bandra', 'district' => '', 'hindi' => 'बांद्रा', 'group' => 'west', 'in' => 'Mumbai',
            'about' => 'Bandra, with Khar and Santacruz, is one of Mumbai\'s premium residential areas, and Bandra Kurla Complex is a major business hub. We move apartments and offices with careful handling of high-value furniture and electronics.',
            'areas' => ['Bandra West', 'Bandra East', 'BKC', 'Khar', 'Santacruz', 'Pali Hill', 'Bandstand'],
            'near' => ['andheri', 'chembur', 'goregaon', 'dadar'],
            'desc' => 'Packers and movers in Bandra, Mumbai: flat shifting in Bandra West, Pali Hill, Khar and Santacruz, office moves in BKC, plus car and bike transport.',
            'local' => [
                ['Flat Shifting in Bandra West, Pali Hill and Khar', 'Bandra West, Pali Hill, Carter Road, Khar and Santacruz have everything from new towers to old buildings with no service lift. Many have strict society rules and narrow roads off Linking Road and Hill Road, so we plan the vehicle size, parking and lift slot in advance, and take extra care with high-value furniture, art and electronics.'],
                ['Office Moves in BKC and Bandra East', 'Bandra Kurla Complex is one of Mumbai\'s main business districts. Office moves here are done at night or on weekends under each building\'s rules, with workstations and IT equipment labelled by seat so your team can start on the next working day.'],
                ['Bandra to Pune, Bengaluru, Delhi and Abroad', 'Many Bandra moves are outstation or international. Pune is about a day by road, Bengaluru two to three days and Delhi NCR three to four, and for overseas moves we handle export packing and shipping by sea or air.'],
            ],
            'faqs' => [
                ['Can you shift a flat in an old Bandra building with no lift?', 'Yes. We send extra hands for the stairs, dismantle heavy furniture upstairs and plan parking on the narrow road.'],
                ['Do you move offices in BKC at night?', 'Yes. We plan BKC office moves for nights or weekends under the building\'s rules.'],
            ],
        ],
        'goregaon' => [
            'name' => 'Goregaon', 'district' => '', 'hindi' => 'गोरेगांव', 'group' => 'west', 'in' => 'Mumbai',
            'about' => 'Goregaon and Malad are home to Film City, Mindspace and many large housing complexes. We handle flat shifting and car and bike transport from Goregaon, Malad and Jogeshwari.',
            'near' => ['andheri', 'kandivali', 'borivali', 'bandra', 'malad'],
            'areas' => ['Goregaon West', 'Goregaon East', 'Film City Road', 'Aarey Colony', 'Oberoi Garden City', 'NESCO', 'Jawahar Nagar', 'Bangur Nagar', 'Motilal Nagar'],
            'local' => [
                ['Flat Shifting in Goregaon West and East', 'Goregaon has large township societies on the East side around Film City Road and the Western Express Highway, and older buildings and housing colonies on the West side around Bangur Nagar, Jawahar Nagar and Motilal Nagar. We plan gate passes and lift slots in the towers and extra hands in buildings without a lift.'],
                ['Office and Media Moves in Goregaon', 'With Film City, NESCO and many office parks, Goregaon has a lot of media and corporate offices. We move studios, equipment and office set-ups at night or on weekends, packing cameras, lights and IT equipment separately.'],
            ],
            'faqs' => [
                ['Do you move studio or production equipment in Goregaon?', 'Yes. Equipment is packed separately, labelled and moved under the building\'s rules, usually at night.'],
                ['Can you shift a flat within Goregaon, say West to East?', 'Yes. Local moves are usually packed, moved and unloaded the same day.'],
            ],
        ],
        'malad' => [
            'name' => 'Malad', 'district' => '', 'hindi' => 'मालाड', 'group' => 'west', 'in' => 'Mumbai',
            'about' => 'Malad, between Goregaon and Kandivali, has big residential areas on both sides of the Western line and the Mindspace office district along Link Road. We move flats, offices, cars and bikes from Malad West and Malad East to anywhere in India.',
            'near' => ['goregaon', 'kandivali', 'andheri'],
            'areas' => ['Malad West', 'Malad East', 'Mindspace', 'Evershine Nagar', 'Orlem', 'Marve Road', 'Kurar Village', 'Pathanwadi'],
            'local' => [
                ['Flat Shifting in Malad West and East', 'Malad West has large societies around Evershine Nagar, Orlem and Marve Road and new towers along Link Road, while Malad East runs along the Western Express Highway. We plan gate passes and lift slots for each building and send extra hands where there is no service lift.'],
                ['Office Moves in Mindspace Malad', 'The Mindspace office district along Link Road has many IT and corporate offices. We move offices at night or on weekends under each building\'s rules, labelling workstations and IT equipment by seat.'],
            ],
            'faqs' => [
                ['Do you move offices in Mindspace Malad?', 'Yes. We plan office moves for nights or weekends and label everything by seat.'],
                ['How long does a move from Malad to Kandivali take?', 'Malad to Kandivali or Goregaon is a short run and is usually done the same day.'],
                ['What is the cheapest way to shift from Malad to Kharghar?', 'If you are moving a full flat, a single dedicated truck booked for the day is usually the best value, because Malad to Kharghar is a one-day move. For a few items, a part-load costs less. Either way, a written quotation with every item listed avoids surprise charges on the day.'],
                ['Do you cover Malad West and Malad East?', 'Yes. We shift flats on both sides, from Evershine Nagar, Orlem and Marve Road in Malad West to the societies along the Western Express Highway in Malad East.'],
                ['What are packers and movers charges in Malad West?', 'There is no fixed price list for Malad West. The charges depend on the size of the flat, the floor and lift at both ends, the packing needed and the distance, so you get a free written quotation that lists packing, labour, transport and insurance separately before you book.'],
            ],
        ],
        'borivali' => [
            'name' => 'Borivali', 'district' => '', 'hindi' => 'बोरीवली', 'group' => 'west', 'in' => 'Mumbai',
            'about' => 'Borivali, Kandivali and Dahisar make up Mumbai\'s northern suburbs near Sanjay Gandhi National Park. We move homes, cars and bikes from Borivali to anywhere in India, with doorstep pickup.',
            'near' => ['kandivali', 'goregaon', 'mira-bhayandar', 'andheri'],
            'areas' => ['Borivali West', 'Borivali East', 'IC Colony', 'Gorai', 'Shimpoli', 'Eksar', 'Dahisar', 'Magathane'],
            'local' => [
                ['Flat Shifting in Borivali West and East', 'Borivali West has large residential areas such as IC Colony, Gorai, Shimpoli and Eksar, while Borivali East runs along the Western Express Highway near Sanjay Gandhi National Park. We plan gate passes and lift slots for the societies and send extra hands for older buildings without a lift.'],
                ['Borivali to Gujarat, Pune and the Rest of India', 'Borivali is at the northern end of Mumbai, close to the highway towards Gujarat, so moves to Ahmedabad, Surat and Vadodara load easily, as well as Pune, Goa, Bengaluru and Delhi NCR. Local moves to Kandivali, Dahisar and Mira Road are usually same-day jobs.'],
            ],
            'faqs' => [
                ['Do you move goods from Borivali to Ahmedabad or Surat?', 'Yes. Gujarat routes load easily from Borivali and are usually delivered within one to two days.'],
                ['Do you cover Dahisar and IC Colony?', 'Yes. We pick up from every part of Borivali and Dahisar.'],
                ['Is there a packers and movers price list for Borivali West?', 'No honest mover can give a fixed price list, because the cost depends on the volume, the floor and lift, the packing and the distance. We give a free written quotation for your Borivali West or East flat after a quick survey, so you know the full price before booking.'],
                ['Do you shift flats in Gorai and Dahisar East and West?', 'Yes. Gorai, IC Colony, Shimpoli and Eksar in Borivali West, and both Dahisar East and Dahisar West, are all areas we pick up from.'],
            ],
        ],
        'kandivali' => [
            'name' => 'Kandivali', 'district' => '', 'hindi' => 'कांदिवली', 'group' => 'west', 'in' => 'Mumbai',
            'about' => 'Kandivali, between Malad and Borivali in Mumbai\'s western suburbs, is one of the city\'s biggest residential areas: Charkop, Mahavir Nagar and Dahanukarwadi on the West side, and Thakur Village and Lokhandwala Township on the East. We handle flat shifting, local and outstation moves, and car and bike transport from every part of Kandivali.',
            'desc' => 'Packers and movers in Kandivali, Mumbai: flat shifting in Kandivali West and East, Charkop and Thakur Village, plus car and bike transport across India.',
            'areas' => ['Kandivali West', 'Kandivali East', 'Charkop', 'Mahavir Nagar', 'Dahanukarwadi', 'Thakur Village', 'Lokhandwala Township', 'Akurli Road', 'Samta Nagar', 'Poisar', 'Link Road'],
            'near' => ['borivali', 'goregaon', 'andheri', 'mira-bhayandar', 'malad'],
            'local' => [
                ['Flat Shifting in Kandivali West: Charkop, Mahavir Nagar and Dahanukarwadi', 'Kandivali West is a mix of large housing societies and older buildings. In Charkop\'s sectors and the societies along Link Road, a truck can usually park near the gate and the day is planned around the society\'s lift and timing rules. Around Mahavir Nagar, Dahanukarwadi and the lanes off SV Road the roads are tighter, so a smaller vehicle shuttles goods out to the truck. We dismantle beds and wardrobes upstairs, pack the kitchen and fragile items in cartons, and label each one by room.'],
                ['Thakur Village, Lokhandwala Township and Kandivali East', 'Kandivali East is dominated by large township-style complexes such as Thakur Village and Lokhandwala Township, with high-rise towers on Akurli Road and off the Western Express Highway. These almost always need a gate pass and a booked service lift, and some allow moving only on certain days. Share the society rules when you book and we time the crew and vehicle to fit, bringing lift and floor protection where the committee asks for it.'],
                ['Car and Bike Transport from Kandivali', 'The Western Express Highway and Link Road both run through Kandivali, so car carriers can reach most societies without trouble. We photograph the car and note the fuel level before loading, and move it on an open or a closed carrier to Pune, Goa, Ahmedabad, Bengaluru, Delhi NCR or any other city. Bikes are packed in foam and corrugated sheets and can travel with your household goods in the same booking.'],
                ['Moving from Kandivali to Other Cities', 'Kandivali families move as often for work as for a bigger flat, so we run both local and long-distance moves from here. Local shifting to Borivali, Malad, Goregaon or Mira Road is normally done the same day. Pune and Nashik are usually about a day by road, Ahmedabad and Goa one to two days, and Delhi NCR three to four, with a Bilty (LR) number so you can track the shipment.'],
            ],
            'faqs' => [
                ['Do you shift flats inside Kandivali, for example Charkop to Thakur Village?', 'Yes. Local moves within Kandivali and to Borivali, Malad and Goregaon are regular bookings for us and are usually finished the same day. We bring the cartons, bubble wrap and corrugated sheets and work around the lift slot your society gives us.'],
                ['Can you handle the gate pass and lift booking in Thakur Village or Lokhandwala Township?', 'Yes. Tell us the society\'s rules and permitted hours when you book and we plan the crew, vehicle and timing around them, with lift and floor protection where required.'],
                ['Can I send just my bike or a few items from Kandivali?', 'Yes. A bike, a few cartons or a single room is booked as a part-load, so you pay for the space actually used rather than a full truck.'],
            ],
        ],
        'dadar' => [
            'name' => 'Dadar', 'district' => '', 'hindi' => 'दादर', 'group' => 'central', 'in' => 'Mumbai',
            'about' => 'Dadar, in the heart of Mumbai around Shivaji Park, has some of the city\'s oldest residential buildings along with Matunga, Prabhadevi and Parel. We move flats, offices, cars and bikes from Dadar to anywhere in Mumbai and India.',
            'near' => ['chembur', 'bandra', 'powai'],
            'areas' => ['Dadar West', 'Dadar East', 'Shivaji Park', 'Matunga', 'Prabhadevi', 'Parel', 'Hindmata', 'Wadala'],
            'local' => [
                ['Shifting from Dadar\'s Old Buildings', 'Many Dadar, Matunga and Shivaji Park buildings are decades old, with narrow staircases and no service lift. We send extra hands for the stairs, dismantle heavy furniture inside the flat, and plan parking and loading on busy streets, often early in the morning before traffic builds up.'],
                ['Prabhadevi, Parel and New Towers', 'Prabhadevi, Parel and Wadala have many new high-rise towers, where moves need a gate pass and a booked service lift. We plan around society rules and protect lifts and corridors where the society asks.'],
            ],
            'faqs' => [
                ['Can you shift a flat in an old Dadar building with no lift?', 'Yes. We send extra hands for the stairs and dismantle heavy furniture inside the flat before carrying it down.'],
                ['Do you cover Matunga, Prabhadevi and Parel?', 'Yes. We pick up from every part of Dadar and the areas around it.'],
            ],
        ],
        'powai' => [
            'name' => 'Powai', 'district' => '', 'hindi' => 'पवई', 'group' => 'central', 'in' => 'Mumbai',
            'about' => 'Powai, with Hiranandani Gardens and IIT Bombay, is a hub for IT professionals and corporate families. We handle high-rise flat shifting, office relocation and car and bike transport from Powai, Kanjurmarg and Vikhroli.',
            'desc' => 'Packers and movers in Powai, Mumbai: high-rise flat shifting in Hiranandani Gardens and Chandivali, office moves, car and bike transport, Vikhroli and Bhandup.',
            'areas' => ['Hiranandani Gardens', 'Powai Vihar', 'Chandivali', 'Saki Vihar Road', 'IIT Bombay', 'Kanjurmarg', 'Vikhroli West', 'Vikhroli East', 'Bhandup West', 'JVLR'],
            'near' => ['andheri', 'mulund', 'chembur', 'thane'],
            'local' => [
                ['High-Rise Flat Shifting in Hiranandani Gardens and Chandivali', 'Powai is a city of towers, and almost every move here is a high-rise move. Societies in Hiranandani Gardens, Chandivali and along Saki Vihar Road ask for a gate pass and a booked service lift, and many allow moving only in a fixed window on weekdays. We confirm those rules before the day, dismantle beds and wardrobes so they fit the lift, protect the lift and corridor where the society asks, and pack furniture, the kitchen and electronics in cartons with bubble wrap and corrugated sheets.'],
                ['Office Relocation in Powai and Vikhroli', 'Powai and Vikhroli have a large number of corporate and IT offices, and moves here are usually planned for a night or a weekend so work is not interrupted. We survey the floor, label workstations and cartons by seat or team, pack servers and IT equipment separately, and coordinate with the building\'s facility team for goods lift access so everything is set up at the new address before the next working day.'],
                ['Vikhroli, Kanjurmarg and Bhandup West', 'Along with Powai itself, we cover the neighbourhoods around it on the eastern side: Vikhroli West and East, Kanjurmarg and Bhandup West along LBS Marg. Many of these are older housing colonies and mid-rise buildings without a service lift, so we send extra hands for the stairs rather than rushing the job, and use a smaller vehicle where the lane is too narrow for the truck.'],
                ['Car and Bike Transport from Powai', 'Powai sits on the Jogeshwari–Vikhroli Link Road, which connects it to both the Western and Eastern Express Highways, so car carriers reach it easily. We collect the car from your society parking, record its condition and fuel level, and move it on an open or closed carrier to Pune, Bengaluru, Hyderabad, Delhi NCR or any other city. Bikes are packed and can travel alone or with your household goods.'],
            ],
            'faqs' => [
                ['Can you shift a flat in Hiranandani Gardens on a weekday?', 'Yes, as long as the society allows it. Most Powai societies have fixed hours for moving, so share them when you book and we plan the crew and lift slot inside that window.'],
                ['Do you also cover Bhandup West, Vikhroli and Kanjurmarg?', 'Yes. We pick up from Bhandup West, Vikhroli East and West, Kanjurmarg and Chandivali as well as all of Powai. Tell us the building and floor so we send the right vehicle and crew.'],
                ['Can you move an IT office in Powai over a weekend?', 'Yes. We plan office moves for nights or weekends, pack and label IT equipment separately, and coordinate goods lift access with your building so your team can start at the new office on Monday.'],
            ],
        ],
        'chembur' => [
            'name' => 'Chembur', 'district' => '', 'hindi' => 'चेंबूर', 'group' => 'central', 'in' => 'Mumbai',
            'about' => 'Chembur, Ghatkopar and Kurla in eastern Mumbai connect the city to Navi Mumbai over the Vashi bridge. We move homes and offices, cars and bikes from Chembur, Ghatkopar, Kurla and Sion.',
            'near' => ['powai', 'navi-mumbai', 'bandra', 'dadar', 'vashi'],
            'areas' => ['Chembur', 'Ghatkopar East', 'Ghatkopar West', 'Kurla', 'Sion', 'Tilak Nagar', 'Diamond Garden', 'Pestom Sagar'],
            'local' => [
                ['Flat Shifting in Chembur and Ghatkopar', 'Chembur and Ghatkopar have a mix of new towers and older housing societies, from Diamond Garden and Pestom Sagar to Tilak Nagar and Ghatkopar East. We plan the vehicle size and lift slot for each building and send extra hands where there is no service lift.'],
                ['Kurla, Sion and Moves to Navi Mumbai', 'Chembur is the gateway to Navi Mumbai across the Vashi bridge, so moves to Vashi, Nerul and Kharghar are common short runs, usually done the same day. We also cover Kurla and Sion, and send goods to Pune, Bengaluru and the rest of India.'],
            ],
            'faqs' => [
                ['How long does a move from Chembur to Navi Mumbai take?', 'Chembur to Vashi, Nerul or Kharghar is a short run and is usually done the same day.'],
                ['Do you cover Ghatkopar, Kurla and Sion?', 'Yes. We pick up from all of these areas.'],
                ['Are there movers and packers near Ghatkopar East, Mumbai?', 'Yes. We pick up from Ghatkopar East and West, next to Chembur and Kurla, and move flats, cars and bikes across Mumbai and India. Tell us the society and floor and we book the lift slot and plan the vehicle for your lane before the shifting day.'],
                ['Do you shift flats in Kurla West, Kurla East and Tilak Nagar?', 'Yes. We cover Kurla West and East, Tilak Nagar, Chembur and Ghatkopar East and West. Many buildings here are older and without a lift, so we plan the crew size for the stairs.'],
            ],
        ],
        'mulund' => [
            'name' => 'Mulund', 'district' => '', 'hindi' => 'मुलुंड', 'group' => 'central', 'in' => 'Mumbai',
            'about' => 'Mulund is Mumbai\'s last suburb on the Central line before Thane, a settled residential area with large housing societies in Mulund West and Mulund East. Because it sits right at the Thane border on the Eastern Express Highway, we run a lot of moves from Mulund both into Thane and out to the rest of India, along with car and bike transport.',
            'desc' => 'Packers and movers in Mulund, Mumbai: flat shifting in Mulund West and East, Mulund Colony and Nahur, local moves to Thane, car and bike transport.',
            'areas' => ['Mulund West', 'Mulund East', 'Mulund Colony', 'Yogi Hills', 'Nahur', 'LBS Marg', 'Panch Rasta', 'Navghar', 'Mulund Check Naka'],
            'near' => ['thane', 'powai', 'chembur'],
            'local' => [
                ['Home Shifting in Mulund West and Mulund East', 'Mulund West has the bigger societies and newer towers, especially along LBS Marg, Mulund Colony, Yogi Hills and towards Nahur, where the day is planned around a gate pass and a booked service lift. Mulund East has more mid-rise buildings and older societies, many without a service lift, so we size the crew for the stairs. In both, we dismantle and wrap furniture, pack the kitchen and fragile items in cartons, and label every carton by room so unpacking is quick.'],
                ['Mulund to Thane and Across Mumbai', 'Mulund is next door to Thane, and moving between the two is one of our most common short jobs: across the Check Naka to Thane West, Ghodbunder Road or Majiwada is usually packed and delivered in a single day. We also move people from Mulund to Powai, Ghatkopar, Chembur and the western suburbs, and plan the timing around traffic on the Eastern Express Highway and LBS Marg.'],
                ['Car and Bike Transport from Mulund', 'With the Eastern Express Highway at its edge, Mulund is easy to reach for car carriers heading to Nashik, Pune, Bengaluru, Delhi NCR and the rest of India. We photograph the car at your society, note the fuel level and existing marks, and move it on an open or closed carrier. Bikes are packed in foam and corrugated sheets and can travel with your household goods in one booking.'],
            ],
            'faqs' => [
                ['How long does a move from Mulund to Thane take?', 'A local move from Mulund to Thane is normally packed, moved and unloaded the same day, depending on the size of the flat and the lift slots at both buildings.'],
                ['Do you cover Nahur, Yogi Hills and Mulund Colony?', 'Yes. We pick up from every part of Mulund West and East, including Nahur, Yogi Hills, Mulund Colony, Panch Rasta and Navghar. Share your building and floor when you book.'],
                ['Can you move a 2 BHK from Mulund East where there is no service lift?', 'Yes. We send extra hands for buildings without a lift, dismantle heavy furniture upstairs and carry it down carefully. Mention the floor when you book so the crew size and timing are right.'],
            ],
        ],
        'thane' => [
            'name' => 'Thane', 'district' => 'Thane', 'hindi' => 'ठाणे', 'group' => 'mmr', 'in' => 'Maharashtra',
            'about' => 'Thane is a big city of lakes and new townships right next to Mumbai. We handle flat shifting, office relocation and car and bike transport from Ghodbunder Road, Majiwada, Naupada, Vartak Nagar and every part of Thane.',
            'desc' => 'Packers and movers in Thane: flat shifting in Thane West, Ghodbunder Road, Vartak Nagar and Thane East, Kalwa moves, plus car and bike transport across India.',
            'areas' => ['Thane West', 'Thane East', 'Ghodbunder Road', 'Majiwada', 'Naupada', 'Vartak Nagar', 'Anand Nagar', 'Kolshet', 'Manpada', 'Vasant Vihar', 'Hiranandani Estate', 'Wagle Estate', 'Kopri', 'Kalwa', 'Balkum', 'Kasarvadavali', 'Brahmand', 'Waghbil'],
            'near' => ['mulund', 'kalyan', 'navi-mumbai', 'powai', 'mira-bhayandar'],
            'local' => [
                ['Flat Shifting on Ghodbunder Road and in Thane West', 'Thane West has grown into one of the biggest high-rise belts in the region, from Majiwada, Manpada and Kolshet to the townships along Ghodbunder Road and Hiranandani Estate. Moves here are planned around the society: a gate pass, a booked service lift and sometimes a fixed moving window. Older parts of Thane West such as Naupada, Vartak Nagar and the colonies around the lakes have more mid-rise buildings, where the staircase sets the crew size. We dismantle furniture upstairs, pack with bubble wrap and corrugated sheets, and label cartons by room.'],
                ['Thane East, Kopri and Kalwa', 'Across the railway line, Thane East and Kopri are denser and older, and across the creek Kalwa has a lot of buildings on narrow roads. For these we send a smaller vehicle that can reach the building and shuttle goods out to the truck, and extra hands where there is no lift. Share your exact building and floor when you book so the right vehicle comes the first time.'],
                ['Car and Bike Transport from Thane', 'Thane sits on the Eastern Express Highway and at the start of the Nashik highway, with Ghodbunder Road connecting it to the Western Express Highway, so carriers can collect from almost any society. We record the car\'s condition and fuel level before loading and move it on an open or closed carrier to Pune, Nashik, Bengaluru, Delhi NCR and every other major city. Bikes are packed and can travel with your household goods.'],
                ['Thane Mein Ghar Shift Karna', 'Thane mein ghar shift karna ho, ya Thane se Mumbai, Pune ya kisi aur shehar jana ho, hamari team packing se unloading tak sab sambhalti hai. Society ke lift aur gate pass ka time pehle confirm hota hai, aur booking se pehle free quotation milta hai.'],
                ['Thane to Mumbai, Pune and Beyond', 'Short moves between Thane and Mulund, Powai, Navi Mumbai or Kalyan are usually finished in a day. Pune and Nashik are normally about a day by road, Bengaluru and Hyderabad two to three days, and Delhi NCR three to four. Every shipment has a Bilty (LR) number you can track on our website.'],
            ],
            'faqs' => [
                ['Do you shift flats on Ghodbunder Road, Anand Nagar and Vartak Nagar?', 'Yes. We cover every part of Thane West, including Ghodbunder Road, Anand Nagar, Vartak Nagar, Majiwada, Manpada and Hiranandani Estate, and plan around each society\'s lift and timing rules.'],
                ['Do you cover Thane East and Kalwa?', 'Yes. We pick up from Thane East, Kopri and Kalwa as well as Thane West, using a smaller vehicle where the road to the building is narrow.'],
                ['How long does a move from Thane to Pune take?', 'Thane to Pune is usually loaded and delivered within about a day by road, depending on when loading finishes and the timing rules at the new building.'],
                ['What are movers and packers rates and price in Thane West?', 'Rates in Thane depend on the size of the flat, the floor and lift at both ends, the packing and the distance, so there is no single price list. We survey the flat in person or by video call and give a written quotation with packing, labour, transport and insurance listed separately.'],
                ['Do you shift flats in Kolshet Road, Hiranandani Estate and Wagle Estate?', 'Yes. We cover Kolshet Road, Hiranandani Estate, Wagle Estate and the rest of Thane West, and we confirm the lift slot and the gate pass with your society before the shifting day.'],
                ['Do you shift from Thane to Bangalore or Hyderabad?', 'Yes. Thane to Bangalore or Hyderabad moves are usually delivered in 2–3 days by road, with the car or bike on a carrier if you are sending one too.'],
            ],
        ],
        'navi-mumbai' => [
            'name' => 'Navi Mumbai', 'district' => 'Thane', 'hindi' => 'नवी मुंबई', 'group' => 'mmr', 'in' => 'Maharashtra',
            'about' => 'Navi Mumbai is a planned city of nodes like Vashi, Nerul, Kharghar and Belapur, with a growing IT and business base. We move flats, offices, cars and bikes from every node of Navi Mumbai to anywhere in India.',
            'desc' => 'Packers and movers in Navi Mumbai: flat shifting in Vashi, Nerul, Kharghar, Belapur, Airoli and Ulwe, office moves, and car and bike transport across India.',
            'areas' => ['Vashi', 'Sanpada', 'Nerul', 'Seawoods', 'CBD Belapur', 'Kharghar', 'Ulwe', 'Airoli', 'Ghansoli', 'Kopar Khairane', 'Turbhe', 'Kamothe', 'Kalamboli'],
            'near' => ['panvel', 'thane', 'chembur', 'kharghar', 'ulwe', 'vashi', 'cbd-belapur', 'nerul', 'airoli'],
            'local' => [
                ['Flat Shifting Across Navi Mumbai\'s Nodes', 'Navi Mumbai is planned in nodes, and each one moves a little differently. Vashi, Sanpada and Nerul have many older CIDCO buildings and mid-rise societies, often without a service lift, so the crew is sized for the stairs. Kharghar, Seawoods and the newer parts of Ulwe and Belapur are mostly high-rise societies that need a gate pass and a booked lift. We plan around those rules, dismantle and wrap furniture, pack the kitchen and fragile items in cartons, and label each carton by room.'],
                ['Kharghar, Ulwe and the Panvel Side', 'Kharghar has become one of the most popular nodes for families, and Ulwe is growing quickly around the new airport and the Atal Setu link to South Mumbai. Many people moving here are coming from Mumbai or Thane into a newly finished tower, where possession dates and society move-in rules matter. If your flat is not ready when the old one has to be vacated, we can hold your goods in storage and deliver them when you get the keys.'],
                ['Office and IT Park Moves in Airoli, Ghansoli and Belapur', 'The Thane–Belapur Road corridor through Airoli, Ghansoli and Turbhe, and the business district at CBD Belapur, have a large number of IT and corporate offices. We plan office moves for nights or weekends, label workstations and IT equipment by seat, and coordinate goods lift access with the building so your team can work from the new address on the next working day.'],
                ['Car and Bike Transport from Navi Mumbai', 'The Sion–Panvel Highway, Thane–Belapur Road and Palm Beach Road connect every node to the Mumbai–Pune Expressway and the highways north and south, so carriers can reach your society easily. We record the car\'s condition and fuel level before loading and move it on an open or closed carrier to Pune, Goa, Bengaluru, Delhi NCR or any other city. Bikes are packed and can travel with your household goods.'],
                ['Packers and Movers in Vashi, Sanpada and Nerul', 'We shift flats in Vashi, Sanpada and Nerul every week, from the older CIDCO sectors near Vashi station to the societies around Nerul and Seawoods. Many of these buildings are mid-rise with no service lift, so we send enough hands for the stairs and plan where the truck will stand on the sector road. A move within Navi Mumbai is usually packed, moved and unloaded in a day, and moves to Mumbai, Thane or Pune leave easily over the Vashi bridge and the Sion–Panvel Highway.'],
                ['Ulwe Sectors and CBD Belapur', 'Ulwe is one of the fastest-growing parts of Navi Mumbai, and we pick up and deliver in every Ulwe sector, Sector 8 and Sector 9 included, as well as the newer towers towards the airport side. CBD Belapur mixes offices with housing sectors, so for a family move there we plan around society timings, and for an office we work after hours. Tell us the sector, the society and the floor when you book and the quotation is made for that building.'],
                ['Navi Mumbai Mein Ghar Shift Karna', 'Navi Mumbai mein Vashi, Nerul, Belapur, Kharghar ya Airoli se ghar shift karna ho, to hamari team packing, loading aur unloading sab sambhalti hai. Society ke gate pass aur lift ka time pehle confirm kiya jata hai, aur booking se pehle free written quotation milta hai.'],
                ['Airoli, Ghansoli and Kopar Khairane by Sector', 'Airoli, Ghansoli and Kopar Khairane are planned in numbered sectors along Thane–Belapur Road. We cover every sector, Airoli Sector 3 and the sectors near the Airoli bridge included, and moves from here to Thane, Mulund or Mumbai are short same-day runs. For long routes, the truck joins the Sion–Panvel Highway or crosses towards Thane for the highways north.'],
            ],
            'faqs' => [
                ['Which is the best way to shift from Mumbai to Kharghar or Ulwe?', 'Book the lift slot at both buildings in advance, keep the possession letter or society NOC ready for the new building, and get a written quotation that includes packing, labour, transport and insurance. Most Mumbai to Kharghar or Ulwe moves are finished in a single day.'],
                ['Do you shift flats within Navi Mumbai, for example Vashi to Kharghar?', 'Yes. Local moves between nodes like Vashi, Nerul, Belapur, Kharghar, Airoli and Ulwe are regular bookings for us and are usually packed, moved and unloaded the same day.'],
                ['Can you store my goods if my new flat in Navi Mumbai is not ready?', 'Yes. We pack and list your goods, keep them in storage for as long as you need, and deliver to your new flat when you get possession. Storage is charged by volume and duration and included in your quotation.'],
                ['What do movers and packers in Navi Mumbai charge?', 'There is no fixed rate card. The charges depend on the volume (a few cartons, a 1 BHK or a 3 BHK), the floor and lift at both ends, the packing needed and the distance. You get a free written quotation that lists packing, labour, transport and insurance separately, so you can compare rates properly.'],
                ['Which are the best packers and movers in Belapur and Vashi Navi Mumbai?', 'Pick a mover that gives a written quotation, a GST invoice and a proper survey. We cover CBD Belapur, Vashi and every other node, and we plan the lift slot and gate pass of your society before the shifting day.'],
                ['What house shifting services do you offer in Navi Mumbai, and what does house shifting include?', 'Our house shifting services in Navi Mumbai cover the whole move: packing, dismantling furniture, loading, transport, unloading and re-assembly, with transit insurance on request. Each item is listed separately in the written quotation so you can see what you pay for.'],
                ['How do I contact packers and movers in Navi Mumbai for a quote? What is your contact number?', 'Call or WhatsApp ' . SITE_PHONE_DISPLAY . ', or fill in the quote form with your node (Vashi, Nerul, Belapur, Kharghar, Ulwe, Airoli…) and your drop city. We call you back with a written quotation.'],
            ],
        ],
        'vashi' => [
            'name' => 'Vashi', 'district' => 'Thane', 'hindi' => 'वाशी', 'group' => 'mmr', 'in' => 'Navi Mumbai',
            'about' => 'Vashi is the oldest and best-connected node of Navi Mumbai, just across the Vashi bridge from Mumbai, with CIDCO sectors, the railway station and a busy market area. We move flats, offices, cars and bikes from Vashi to anywhere in Mumbai and India.',
            'desc' => 'Packers and movers in Vashi, Navi Mumbai: flat shifting in Vashi sectors, Sanpada and Juinagar, office moves, car and bike transport, written quote.',
            'near' => ['navi-mumbai', 'chembur', 'thane'],
            'areas' => ['Vashi Sector 1', 'Vashi Sector 9', 'Vashi Sector 17', 'Vashi Sector 28', 'Vashi Sector 30', 'Vashi Sector 29', 'Vashi Railway Station', 'Vashi Gaon', 'Sanpada', 'Juinagar', 'Turbhe', 'Koparkhairane'],
            'local' => [
                ['Packers and Movers in Vashi Sectors', 'We shift flats in every Vashi sector, from the older CIDCO buildings in the lower-numbered sectors to the newer societies in Sector 28 to 30. Many of the older buildings have no service lift, so we send enough hands for the stairs and plan where the truck will stand on the sector road. Societies with a lift usually ask for a gate pass and a booked slot, which we arrange with your committee before the day.'],
                ['Vashi to Mumbai, Thane and Pune', 'Vashi sits at the Mumbai end of Navi Mumbai: the Vashi bridge leads to Mankhurd and Chembur, and the Sion–Panvel Highway and Thane–Belapur Road run through it. A move from Vashi to Mumbai or Thane is usually packed, moved and unloaded in a day, and Pune is a short run by the Expressway. Cars and bikes can go with your household goods or on their own carrier.'],
                ['Shop and Office Moves in Vashi', 'Vashi has a lot of small offices, clinics and shops around the station and market area. We move them after working hours, label files and equipment by desk or shelf and use a goods lift or a handcart where the road is crowded, so you can open on time at the new address.'],
                ['Vashi Mein Ghar Shift Karna', 'Vashi mein ghar ya office shift karna ho, ya Vashi se Mumbai, Pune ya kisi aur shehar jana ho, hamari team packing se unloading tak sab sambhalti hai. Society ke gate pass aur lift ka time pehle confirm kiya jata hai, aur booking se pehle free written quotation milta hai.'],
            ],
            'faqs' => [
                ['Do you shift flats in Vashi Sector 17, Sector 28 and Sector 30?', 'Yes. We cover every Vashi sector, and we also pick up from Sanpada, Juinagar and Turbhe next door. Tell us the sector, the society and the floor when you book.'],
                ['What are packers and movers charges in Vashi?', 'There is no fixed rate card. The charges depend on the size of the flat, the floor and lift at both ends, the packing needed and the distance. You get a free written quotation that lists packing, labour, transport and insurance separately.'],
                ['How long does a move from Vashi to Mumbai take?', 'A move from Vashi to Mumbai is usually packed, moved and unloaded the same day, depending on the size of the flat and the lift slots at both buildings.'],
                ['Can you shift only a few items or a single bike from Vashi?', 'Yes. Small loads and single bikes are packed and sent in a shared or part load, and the written quotation shows the charge for that load only.'],
            ],
        ],
        'cbd-belapur' => [
            'name' => 'CBD Belapur', 'district' => 'Thane', 'hindi' => 'सीबीडी बेलापुर', 'group' => 'mmr', 'in' => 'Navi Mumbai',
            'about' => 'CBD Belapur is the business district at the southern end of Navi Mumbai\'s Thane–Belapur corridor, with offices, bank branches, the railway station and residential sectors. We move flats, offices, cars and bikes from CBD Belapur to anywhere in Mumbai and India.',
            'desc' => 'Packers and movers in CBD Belapur, Navi Mumbai: flat and office shifting in Belapur sectors, Seawoods and Agroli, car and bike transport, written quote.',
            'near' => ['navi-mumbai', 'kharghar', 'panvel', 'vashi', 'nerul'],
            'areas' => ['CBD Belapur Sector 8', 'CBD Belapur Sector 11', 'CBD Belapur Sector 15', 'CBD Belapur Railway Station', 'Belapur Gaon', 'Agroli', 'Seawoods', 'Nerul', 'Kharghar', 'Kharghar Sector 7'],
            'local' => [
                ['Packers and Movers near CBD Belapur', 'If you are looking for packers and movers near CBD Belapur, we pick up from every Belapur sector, Belapur Gaon, Agroli and the societies towards Seawoods. Many buildings here are mid-rise with limited parking, so we confirm where the truck can stand, the gate pass and the lift slot with your society before the day, and send extra hands for any building without a service lift.'],
                ['Office Moves in the Belapur Business District', 'CBD Belapur has many small and mid-size offices, bank branches and consultancies. We move them after working hours: desks and chairs are tagged, files and IT equipment are packed in labelled cartons, and cables are bundled and marked so the new office is ready for the next working day. A GST invoice is provided for the books.'],
                ['Belapur to Mumbai, Pune and Beyond', 'Belapur sits on the Thane–Belapur Road and close to the Sion–Panvel Highway, so Mumbai, Thane and Navi Mumbai\'s other nodes are usually same-day moves, and Pune is a short run by the Expressway. Goods for Goa, Bengaluru or Delhi NCR are loaded in the same way, and cars and bikes can travel with your household goods or on their own carrier.'],
                ['Belapur Mein Ghar Shift Karna', 'CBD Belapur mein ghar ya office shift karna ho, ya Belapur se Mumbai, Pune ya kisi aur shehar jana ho, hamari team packing se unloading tak sab sambhalti hai. Society ke gate pass aur lift ka time pehle confirm hota hai, aur booking se pehle free written quotation milta hai.'],
            ],
            'faqs' => [
                ['Do you shift flats in CBD Belapur Sector 11 and Sector 15?', 'Yes. We cover every Belapur sector, plus Belapur Gaon, Agroli and Seawoods. Tell us the sector, the society and the floor when you book.'],
                ['Which are the best packers and movers near CBD Belapur?', 'Pick a mover that surveys your flat, gives a written quotation and a GST invoice, and plans your society\'s gate pass and lift slot in advance. We do all of this for Belapur moves, and most are finished within a day.'],
                ['Can you move my office in CBD Belapur on a weekend?', 'Yes. Office moves are usually planned after working hours or on a weekend, with desks tagged, files and IT equipment boxed and labelled, so you can open on time at the new address.'],
                ['What are packers and movers charges in CBD Belapur?', 'There is no fixed rate card. The charges depend on the volume, the floor and lift at both ends, the packing and the distance. You get a free written quotation that lists packing, labour, transport and insurance separately.'],
            ],
        ],
        'nerul' => [
            'name' => 'Nerul', 'district' => 'Thane', 'hindi' => 'नेरुल', 'group' => 'mmr', 'in' => 'Navi Mumbai',
            'about' => 'Nerul is a central node of Navi Mumbai between Vashi and CBD Belapur, with a railway station, a busy market, many housing societies and the Palm Beach Road corridor. We move flats, offices, cars and bikes from Nerul to anywhere in Mumbai and India.',
            'desc' => 'Packers and movers in Nerul, Navi Mumbai: flat shifting in Nerul East and West, Seawoods and Palm Beach Road, car and bike transport, free written quote.',
            'near' => ['navi-mumbai', 'vashi', 'cbd-belapur', 'kharghar', 'airoli'],
            'areas' => ['Nerul East', 'Nerul West', 'Nerul Sector 6', 'Nerul Sector 20', 'Nerul Sector 50', 'Nerul Railway Station', 'Nerul Gaon', 'Palm Beach Road', 'Seawoods', 'Sanpada', 'Juinagar'],
            'local' => [
                ['Packers and Movers Near Nerul East and West', 'Looking for packers and movers near you in Nerul? We pick up from both sides of the railway line: Nerul West with its older CIDCO sectors and market streets, and Nerul East with newer societies. Older buildings often have no service lift, so we plan crew and handcarts for the stairs, and for societies with a lift we book the slot and gate pass in advance.'],
                ['Seawoods, Palm Beach Road and Sanpada', 'Many Nerul moves start or end at the societies along Palm Beach Road and around Seawoods, or in neighbouring Sanpada and Juinagar. These are tower societies with moving-hours rules, so we confirm the lift, parking and gate pass with your society office before the day and carry floor protection for lifts and corridors.'],
                ['Nerul to Mumbai, Thane and Pune', 'Nerul is connected to Mumbai and Thane by the Sion–Panvel Highway and the Thane–Belapur Road, so most moves inside Mumbai Metropolitan Region are packed, loaded and delivered the same day. Pune is a short run by the Mumbai–Pune Expressway. Cars go on an open or closed carrier and bikes are packed in foam and corrugated sheets, each with a Bilty (LR) number.'],
                ['Nerul Mein Ghar Shift Karna', 'Nerul mein ghar ya office shift karna ho, ya Nerul se Mumbai, Pune ya kisi aur shehar jana ho, hamari team packing se unloading tak sab sambhalti hai. Society ke gate pass aur lift ka time pehle confirm kiya jata hai, aur booking se pehle free written quotation milta hai.'],
            ],
            'faqs' => [
                ['Which packers and movers near me in Nerul will survey the flat first?', 'We do. A survey at your flat or a video call comes first, and you get a written quotation that lists packing, labour, transport and insurance separately before you book. Tell us the sector, the society and the floor so we plan the crew and the lift.'],
                ['What is the contact number for packers and movers in Nerul?', 'You can call us on ' . SITE_PHONE_DISPLAY . ' or send the pickup and drop details on our quote page, and we will reply with a free written quotation for your Nerul move.'],
                ['Do you shift flats in Nerul Sector 6, Sector 20 and Sector 50?', 'Yes. We cover every Nerul sector on both sides of the station, as well as Seawoods, Sanpada and Juinagar next door. Share the society and floor when you book.'],
                ['How long does a move from Nerul to Mumbai or Thane take?', 'A move from Nerul to Mumbai or Thane is usually packed, moved and unloaded the same day, depending on the size of the flat and the lift slots at both buildings.'],
            ],
        ],
        'airoli' => [
            'name' => 'Airoli', 'district' => 'Thane', 'hindi' => 'ऐरोली', 'group' => 'mmr', 'in' => 'Navi Mumbai',
            'about' => 'Airoli is the northern gateway of Navi Mumbai on the Thane–Belapur Road, next to the Airoli bridge to Mulund and Thane, with numbered sectors, an IT park corridor and many housing societies. We move flats, offices, cars and bikes from Airoli to anywhere in Mumbai and India.',
            'desc' => 'Packers and movers in Airoli, Navi Mumbai: flat shifting in Airoli Sector 3 and other sectors, office moves, car and bike transport, free written quote.',
            'near' => ['navi-mumbai', 'thane', 'mulund', 'nerul'],
            'areas' => ['Airoli Sector 1', 'Airoli Sector 2', 'Airoli Sector 3', 'Airoli Sector 4', 'Airoli Sector 5', 'Airoli Sector 8', 'Airoli Sector 10', 'Airoli Sector 15', 'Airoli Sector 19', 'Airoli Sector 20', 'Airoli Railway Station', 'Airoli Bridge', 'Ghansoli', 'Kopar Khairane'],
            'local' => [
                ['Packers and Movers in Airoli Sector 3 and Nearby Sectors', 'We shift flats in every Airoli sector, Sector 3 included, from older buildings that may have no service lift to newer society towers with a gate pass and a booked lift slot. Before the day we confirm the lift, parking and moving hours with your society office and plan the crew for the stairs where needed. Local moves to Ghansoli, Kopar Khairane or Thane are usually packed, moved and unloaded the same day.'],
                ['Airoli Bridge, Mulund and Thane Moves', 'The Airoli bridge and the Thane–Belapur Road link Airoli to Mulund, Thane and the Eastern Express Highway, so many moves run between Airoli and Mumbai suburbs such as Mulund, Powai and Ghatkopar. The truck takes the bridge or the Thane–Belapur Road, depending on the time of day and traffic, and we tell you the expected arrival window.'],
                ['Office and IT Park Moves in Airoli', 'Airoli has a large number of IT and corporate offices near the Thane–Belapur Road corridor. We plan office moves for nights or weekends, label workstations and IT equipment by seat and coordinate goods lift access with the building so your team can work from the new address on the next working day.'],
                ['Car and Bike Transport from Airoli', 'We move cars on open or closed carriers and bikes packed in foam and corrugated sheets from Airoli to Pune, Goa, Bengaluru, Delhi NCR and other cities. The condition and fuel level are noted at pickup, and every shipment has a Bilty (LR) number you can track on our website.'],
                ['Airoli Mein Ghar Shift Karna', 'Airoli mein ghar ya office shift karna ho, ya Airoli se Mumbai, Thane, Pune ya kisi aur shehar jana ho, hamari team packing se unloading tak sab sambhalti hai. Society ke gate pass aur lift ka time pehle confirm kiya jata hai, aur booking se pehle free written quotation milta hai.'],
            ],
            'faqs' => [
                ['Do you shift flats in Airoli Sector 3 and other sectors?', 'Yes. We cover every Airoli sector, Sector 3 included, as well as Ghansoli and Kopar Khairane next door. Tell us the society, sector and floor when you book so we plan the crew, the lift slot and the vehicle.'],
                ['What is the contact number for packers and movers in Airoli?', 'You can call us on ' . SITE_PHONE_DISPLAY . ' or send the pickup and drop details on our quote page, and we will reply with a free written quotation for your Airoli move.'],
                ['How long does a move from Airoli to Mulund or Thane take?', 'A move from Airoli to Mulund, Thane or other parts of Mumbai is usually packed, moved and unloaded the same day, depending on the size of the flat and the lift slots at both buildings.'],
                ['Can you shift an office from Airoli?', 'Yes. We plan office moves for nights or weekends, label workstations by seat and coordinate goods lift access with the building. Share the headcount and the date for a free written quotation.'],
            ],
        ],
        'kharghar' => [
            'name' => 'Kharghar', 'district' => 'Raigad', 'hindi' => 'खारघर', 'group' => 'mmr', 'in' => 'Navi Mumbai',
            'about' => 'Kharghar is one of Navi Mumbai\'s most popular nodes, with Central Park, the golf course, the Kharghar hills and large residential sectors. We move flats, offices, cars and bikes from Kharghar to anywhere in Mumbai and India.',
            'near' => ['navi-mumbai', 'panvel', 'chembur', 'ulwe', 'cbd-belapur'],
            'areas' => ['Sector 2-7', 'Sector 10', 'Sector 12', 'Sector 15', 'Sector 18', 'Sector 19', 'Sector 20', 'Sector 21', 'Sector 34', 'Sector 35', 'Sector 36', 'Central Park', 'Utsav Chowk', 'Hiranandani Kharghar', 'Kharghar Hills', 'Sector 30'],
            'local' => [
                ['Flat Shifting Across Kharghar\'s Sectors', 'Kharghar is planned in sectors, with older CIDCO buildings in the lower sectors and new high-rise societies further up towards the hills and around Central Park. We plan gate passes and lift slots in the towers and send extra hands for older buildings without a lift.'],
                ['Moving Into a New Flat in Kharghar', 'Many people are moving into newly finished towers in Kharghar from Mumbai or Thane. If possession is delayed, we can keep your goods in storage and deliver them when you get the keys, so you are not paying for two moves.'],
                ['Kharghar to Mumbai, Pune and Beyond', 'Kharghar sits on the Sion–Panvel Highway, so Mumbai, Thane and Pune are easy runs, and long routes to Goa and Bengaluru load from nearby Panvel. Local moves within Navi Mumbai are usually same-day jobs.'],
            ],
            'faqs' => [
                ['Which are the best packers and movers in Kharghar for a society move?', 'Look for a written quotation, a GST invoice and a mover who plans your society\'s gate pass and lift slot in advance. We do all three, and most Kharghar moves are finished in a day.'],
                ['Are you packers and movers for Kharghar, Navi Mumbai, including the hills side and Central Park?', 'Yes. We are packers and movers for every part of Kharghar in Navi Mumbai, from the sectors near Utsav Chowk and Central Park to the Kharghar Hills side. Send the sector, society and floor and we plan the lift slot, gate pass and vehicle size before the day.'],
                ['Can you store my goods until my Kharghar flat is ready?', 'Yes. We pack, list and store your goods and deliver them when you get possession.'],
                ['Do you shift flats in Kharghar Sector 10, 15, 20 and 35?', 'Yes. We cover every Kharghar sector, from the older CIDCO buildings in Sector 10, 12 and 15 to the towers in Sector 18, 19, 20, 21 and 34 to 36. Tell us the sector, society and floor when you book.'],
                ['What does a move from Malad or Mumbai to Kharghar cost?', 'It depends on the size of the flat, the floor and lift at both ends and how much packing is needed, not just the distance. You get a free written quotation that lists packing, labour, transport and insurance, and a move from Malad, Andheri or Thane to Kharghar is usually finished in a single day.'],
                ['What are packers and movers rates in Kharghar?', 'The rate depends on the size of the flat, the floor and lift at both ends, the packing and the distance. We give a free written quotation for your sector and society, with packing, labour, transport and insurance listed separately.'],
            ],
        ],
        'ulwe' => [
            'name' => 'Ulwe', 'district' => 'Raigad', 'hindi' => 'उलवे', 'group' => 'mmr', 'in' => 'Navi Mumbai',
            'about' => 'Ulwe is a fast-growing node of Navi Mumbai near the Atal Setu link and the new airport, with many new high-rise societies. We move flats, cars and bikes from Ulwe sectors to anywhere in Mumbai and India.',
            'desc' => 'Packers and movers in Ulwe, Navi Mumbai: flat shifting in Sector 8, Sector 9 and other sectors, storage till possession, car and bike transport.',
            'near' => ['navi-mumbai', 'panvel', 'kharghar'],
            'areas' => ['Ulwe Sector 5', 'Ulwe Sector 8', 'Ulwe Sector 9', 'Ulwe Sector 10', 'Ulwe Sector 17', 'Ulwe Sector 19', 'Ulwe Sector 21', 'Ulwe Railway Station', 'Bamandongri', 'Targhar', 'Dronagiri Road'],
            'local' => [
                ['Packers and Movers in Ulwe Sector 8 and Sector 9', 'We shift flats in every Ulwe sector, including Sector 8 and Sector 9, where most buildings are new high-rise societies. These need a gate pass, a booked service lift and sometimes a fixed moving window, so we confirm the rules with your society before the day. Many people here are moving in from Mumbai, Thane or Kharghar, and a local move from one of these into Ulwe is usually packed, moved and unloaded in a single day.'],
                ['Storage Until Your Ulwe Flat Is Ready', 'Possession dates in new Ulwe projects often slip, and the old flat may have to be vacated first. We pack and list your goods, keep them in storage for as long as you need and deliver to your Ulwe flat when you get the keys, so you pay for one move and not two. Storage is charged by volume and duration and is listed separately in your written quotation.'],
                ['Ulwe to Mumbai, Pune and Beyond', 'Ulwe is close to the Atal Setu link towards South Mumbai and to the Sion–Panvel Highway, so Mumbai, Thane and Pune are easy runs, and Goa and Bengaluru load from nearby Panvel. We also move cars and bikes from Ulwe: the car goes on an open or closed carrier and the bike is packed in foam and corrugated sheets. Every shipment has a Bilty (LR) number you can track on our website.'],
                ['Ulwe Mein Ghar Shift Karna', 'Ulwe mein naye flat mein ghar shift karna ho, ya Ulwe se Mumbai, Pune ya kisi aur shehar jana ho, hamari team packing se unloading tak sab sambhalti hai. Society ke gate pass aur lift ka time pehle confirm kar liya jata hai, aur booking se pehle free written quotation milta hai.'],
            ],
            'faqs' => [
                ['Do you shift flats in Ulwe Sector 8 and Sector 9?', 'Yes. We cover every Ulwe sector, including Sector 8 and Sector 9. Tell us the society, sector and floor when you book so we plan the lift slot, the vehicle and the crew.'],
                ['Can you keep my goods in storage until my Ulwe flat is ready?', 'Yes. We pack, list and store your goods and deliver them to your Ulwe flat when you get possession. Storage is charged by volume and duration.'],
                ['What do packers and movers in Ulwe charge?', 'There is no fixed rate card. The charges depend on the size of the flat, the floor and lift at both ends, the packing needed and the distance. You get a free written quotation that lists packing, labour, transport and insurance separately.'],
                ['How long does a move from Mumbai or Thane to Ulwe take?', 'A move from Mumbai or Thane to Ulwe is usually packed, moved and unloaded the same day, depending on the size of the flat and the lift slots at both buildings.'],
            ],
        ],
        'panvel' => [
            'name' => 'Panvel', 'district' => 'Raigad', 'hindi' => 'पनवेल', 'group' => 'mmr', 'in' => 'Maharashtra',
            'about' => 'Panvel is a fast-growing city at the start of the Mumbai–Pune Expressway, close to the new Navi Mumbai airport. We handle home shifting and car and bike transport from Panvel, New Panvel, Kamothe and Kalamboli.',
            'near' => ['navi-mumbai', 'kalyan', 'kharghar'],
            'areas' => ['Panvel', 'New Panvel', 'Kamothe', 'Kalamboli', 'Khanda Colony', 'Karanjade', 'Taloja', 'Taloja Phase 1', 'Taloja Phase 2'],
            'local' => [
                ['Home Shifting in Panvel, New Panvel and Kamothe', 'Panvel has grown fast with new societies in New Panvel, Kamothe, Karanjade and Khanda Colony alongside the old town. Moves into new towers are planned around possession dates and society rules, and we can store goods if your flat is not ready.'],
                ['Kalamboli, Taloja and Commercial Moves', 'Kalamboli\'s steel market and the Taloja industrial area mean a share of our Panvel work is commercial: machinery, stock and office set-ups, wrapped or crated and loaded with suitable equipment.'],
                ['Panvel to Pune, Goa and Beyond', 'Panvel is at the start of the Mumbai–Pune Expressway and on the highway south towards Goa, so Pune is a short run and Goa and Bengaluru load easily. Local moves to Navi Mumbai and Mumbai are usually same-day jobs.'],
            ],
            'faqs' => [
                ['How long does a move from Panvel to Pune take?', 'Panvel to Pune is a short run on the Expressway and is usually done the same day.'],
                ['Do you cover Kamothe, Kalamboli and Taloja?', 'Yes. We pick up from every part of Panvel and the nodes around it.'],
                ['Do you cover both Panvel and New Panvel?', 'Yes. New Panvel is the planned CIDCO node next to the old Panvel town, and we pick up from both, along with Kamothe, Kalamboli, Karanjade and Khanda Colony.'],
                ['Do you shift flats in Taloja Phase 1 and Phase 2 and Karanjade?', 'Yes. Taloja Phase 1 and Phase 2, Karanjade, Kamothe and Kalamboli are all regular pickups for us. Many of the societies there are new towers, so we book the lift and the gate pass for your shifting day.'],
                ['Which packers and movers in Panvel, Navi Mumbai handle society moves?', 'We handle society moves in Panvel and New Panvel, including gate pass, service lift and moving-hours rules. Tell us the society and floor when you book and the written quotation is made for that building.'],
                ['What do packers and movers in Panvel and Kamothe charge?', 'The price depends on the volume, the floors and lifts at both ends, the packing and the distance, not on a fixed rate card. You get a free written quotation before booking, with each charge listed.'],
                ['Are there good packers and movers in Panvel for a move to or from Mumbai?', 'Yes. Panvel to Mumbai and Mumbai to Panvel are routine same-day moves for us, through the Sion–Panvel Highway. We survey the flat, book the lift and gate pass at both societies and give a written quotation before you commit.'],
            ],
        ],
        'kalyan' => [
            'name' => 'Kalyan & Dombivli', 'district' => 'Thane', 'hindi' => 'कल्याण', 'group' => 'mmr', 'in' => 'Maharashtra',
            'about' => 'Kalyan and Dombivli are twin cities on the Central line with many large housing societies. We move households, cars and bikes from Kalyan, Dombivli, Ambernath and Badlapur.',
            'near' => ['thane', 'panvel', 'navi-mumbai'],
            'areas' => ['Kalyan West', 'Kalyan East', 'Dombivli East', 'Dombivli West', 'Ambernath', 'Badlapur', 'Titwala', 'Ulhasnagar'],
            'local' => [
                ['Home Shifting in Kalyan and Dombivli', 'Kalyan and Dombivli are full of large housing societies on both sides of the Central line, with new towers towards the outskirts. We plan gate passes and lift slots and send extra hands for older buildings without a lift.'],
                ['Ambernath, Badlapur and Ulhasnagar', 'Beyond Kalyan we cover Ambernath, Badlapur, Ulhasnagar and Titwala, where many families have moved for bigger homes. Moves into Mumbai, Thane or Navi Mumbai are usually same-day jobs, and goods go to Pune, Nashik and the rest of India.'],
            ],
            'faqs' => [
                ['Do you cover Ambernath, Badlapur and Ulhasnagar?', 'Yes. We pick up from all of these and every part of Kalyan and Dombivli.'],
                ['How long does a move from Dombivli to Thane take?', 'Dombivli to Thane is a short run and is usually done the same day.'],
                ['What is the contact number for movers and packers in Dombivli East, and how do I book?', 'Call or WhatsApp ' . SITE_PHONE_DISPLAY . ', or fill in the quote form with your Dombivli East or West address and the drop city. We share a written quotation before you book.'],
                ['Do you shift flats in Ambernath East and West and Badlapur East and West?', 'Yes. We pick up from both sides of the railway line in Ambernath and Badlapur, and from Kalyan West, Kalyan East and Ulhasnagar.'],
            ],
        ],
        'mira-bhayandar' => [
            'name' => 'Mira Bhayandar', 'district' => 'Thane', 'hindi' => 'मीरा भायंदर', 'group' => 'mmr', 'in' => 'Maharashtra',
            'about' => 'Mira Road and Bhayandar sit just north of Dahisar on the Western line. We handle flat shifting and car and bike transport from Mira Road, Bhayandar and Kashimira.',
            'near' => ['borivali', 'vasai-virar', 'thane'],
            'desc' => 'Packers and movers in Mira Road and Bhayandar (Bhayander): flat shifting in Mira Road East, Bhayandar West and East, Kashimira, car and bike transport.',
            'areas' => ['Mira Road East', 'Bhayandar West', 'Bhayandar East', 'Kashimira', 'Shanti Nagar', 'Beverly Park'],
            'local' => [
                ['Flat Shifting in Mira Road and Bhayandar', 'Mira Road and Bhayandar are mostly apartment societies, from Shanti Nagar and Beverly Park to the new towers near Kashimira. We plan gate passes and lift slots, dismantle furniture upstairs and label cartons by room.'],
                ['House Shifting Services in Mira Road', 'Our house shifting services in Mira Road cover packing, dismantling and re-assembling furniture, loading, transport, unloading and transit insurance on request, and each item is listed separately in the written quotation. Most Mira Road and Bhayandar societies need a gate pass and a booked service lift, so we confirm the slot with your committee before the day.'],
                ['Routes from Mira Bhayandar', 'Kashimira sits where the Western Express Highway meets Ghodbunder Road and the highway towards Gujarat, so moves to Thane, Gujarat, Pune and the rest of India load easily. Local moves to Borivali and Dahisar are usually same-day jobs.'],
            ],
            'faqs' => [
                ['Do you move goods from Mira Road to Gujarat?', 'Yes. Gujarat routes load easily from Mira Road and Kashimira.'],
                ['How long does a move from Mira Road to Thane take?', 'Mira Road to Thane via Ghodbunder Road is a short run, usually done the same day.'],
                ['What are packers and movers charges in Mira Road?', 'Charges depend on how much you are moving, the floor and lift, the packing and where it is going. We give a free written quotation for your Mira Road East or Bhayandar flat with packing, labour, transport and insurance listed separately.'],
                ['What is the contact number of movers and packers in Mira Road?', 'You can call or WhatsApp us on ' . SITE_PHONE_DISPLAY . ' or send the pickup and drop details on our quote page, and we reply with a free written quotation for your Mira Road or Bhayandar move.'],
                ['Do you offer house shifting services in Mira Road East?', 'Yes. We pack, move and unpack flats in Mira Road East, Kashimira, Shanti Nagar, Beverly Park and Bhayandar, and local moves to Borivali, Thane or Dahisar are usually done the same day.'],
            ],
        ],
        'vasai-virar' => [
            'name' => 'Vasai Virar', 'district' => 'Palghar', 'hindi' => 'वसई विरार', 'group' => 'mmr', 'in' => 'Maharashtra',
            'about' => 'Vasai, Nalasopara and Virar form a large residential belt north of Mumbai. We pick up household goods, cars and bikes from Vasai Virar and deliver them anywhere in India.',
            'near' => ['mira-bhayandar', 'borivali'],
            'areas' => ['Vasai West', 'Vasai East', 'Nalasopara East', 'Nalasopara West', 'Virar West', 'Virar East', 'Naigaon'],
            'local' => [
                ['Flat Shifting in Vasai, Nalasopara and Virar', 'Vasai, Nalasopara and Virar have large numbers of apartment societies on both sides of the Western line. We plan gate passes and lift slots, send extra hands for buildings without a lift, and label every carton by room.'],
                ['Vasai Virar to Mumbai, Gujarat and Beyond', 'The Mumbai–Ahmedabad highway runs past Vasai and Virar, so moves to Gujarat load easily, and Mumbai, Thane and Pune are regular runs. Cars and bikes travel on carriers or with your household goods.'],
            ],
            'faqs' => [
                ['Do you cover Nalasopara and Naigaon?', 'Yes. We pick up from every part of Vasai, Nalasopara, Naigaon and Virar.'],
                ['Can you move goods from Virar to Ahmedabad?', 'Yes. Gujarat routes load easily from Vasai Virar and are usually delivered within one to two days.'],
            ],
        ],
    ],
    'routes' => [
        ['Pune', '1 day'],
        ['Nashik', '1 day'],
        ['Goa', '1–2 days'],
        ['Ahmedabad', '1–2 days'],
        ['Bengaluru', '2–3 days'],
        ['Hyderabad', '2–3 days'],
        ['Delhi NCR', '3–4 days'],
        ['Chennai', '3–4 days'],
        ['Kolkata', '4–5 days'],
        ['Chandigarh / Punjab', '4–5 days'],
    ],
    'quick' => ['Pune', 'about one day'],
    'car_to' => 'Pune, Goa, Bengaluru, Hyderabad, Delhi NCR',
    'faqs' => [
        ['Which areas of Mumbai do you serve?', 'We pick up from all of Mumbai, from South Mumbai to the western and central suburbs, and from Thane, Navi Mumbai, Panvel, Kalyan, Mira Bhayandar and Vasai Virar.'],
        ['How much do packers and movers charge in Mumbai?', 'The cost depends on how much you are moving, the distance, floor and lift access, and the type of vehicle needed. Share your pickup and drop city on our quote page or call ' . SITE_PHONE_DISPLAY . ' and we will give you a clear estimate, free of charge.'],
        ['Do you handle society permissions and lift booking?', 'Yes. Tell us your society rules when you book and we plan the move around lift timings and entry permissions, so shifting day goes smoothly.'],
        ['Do you transport cars and bikes from Mumbai?', 'Yes. We move cars by closed or open carrier and bikes in proper packing from Mumbai to all major cities in India, with transit insurance.'],
        ['How do I choose the best packers and movers in Mumbai?', 'Compare written quotations rather than phone estimates, and check that each one lists packing, labour, transport and insurance separately. Ask whether the movers and packers will do the job themselves or pass it to someone else, ask for a GST invoice and a trackable Bilty (LR) number, and confirm they will handle your society\'s gate pass and lift booking. A quote far below the rest usually grows on shifting day.'],
        ['Do you offer warehouse storage in Mumbai?', 'Yes. We store household goods, office furniture and business stock in Mumbai for a few weeks or several months. Everything is packed and listed on an inventory, storage is charged by volume and duration, and we deliver to your new address in Mumbai or any other city when you are ready.'],
        ['Do you do international shifting from Mumbai?', 'Yes. We pack and ship household goods from Mumbai to other countries by sea or air freight, with export-grade packing and an inventory for customs. Share the destination, the volume and your dates for a written quotation.'],
        ['How can I get affordable packers and movers in Mumbai without losing quality?', 'Ask for a written quotation with every item listed, book a part-load if you are moving only a few items, and avoid quotes that are far below the rest, because those are usually made up later on shifting day. Our quotation includes packing, labour, transport and insurance, so the price you agree is the price you pay.'],
        ['Are you a verified, registered company?', 'We are a GST-registered company and every move comes with a GST invoice, a written quotation, transit insurance on request and a Bilty (LR) number you can track on our website.'],
        ['How long does shifting from Mumbai to Delhi or Bengaluru take?', 'Mumbai to Pune is usually about one day, Bengaluru or Hyderabad 2–3 days, and Delhi NCR 3–4 days by road.'],
        ['How do I transport my car from Mumbai to Delhi?', 'Book a car carrier: we collect the car from your society, photograph its condition and note the fuel level, load it on an open or closed carrier and deliver it to your Delhi NCR address, usually in 3–5 days. Keep the RC and insurance papers in the car and the fuel low.'],
        ['What is the contact number of movers and packers in Mumbai?', 'Call or WhatsApp ' . SITE_PHONE_DISPLAY . ', or fill in the quote form with your pickup area in Mumbai and your drop city. We call you back with a free written quotation.'],
        ['How do I transport my bike from Pune to Mumbai?', 'Book a door-to-door bike parcel by road: we collect the bike in Pune, pack it in foam and corrugated sheets and deliver it to your Mumbai address, usually within a day or two. Keep the RC copy and a photo ID ready, and drain or keep the fuel low as advised when you book.'],
        ['Can I send my bike from Mumbai to Goa, Pune or Bangalore without booking it by train?', 'Yes. We pack the bike in foam and corrugated sheets and send it by road, door to door, so you do not have to handle a railway parcel booking. It can go on its own or with your household goods.'],
    ],
];

// Flat lookup: city slug => city data + its region slug
$locCities = [];
foreach ($locations as $rs => $r) {
    foreach ($r['cities'] as $cs => $c) {
        $c['region'] = $rs;
        $locCities[$cs] = $c;
    }
}

// SEO keyword phrases for one page, grouped. Used for the meta keywords and
// the visible "Popular searches" block on each local page.
function loc_keywords($name, $in, $hindi, $routes) {
    $p = strtolower(explode(' & ', $name)[0]);
    $i = strtolower($in);
    $dest = [];
    foreach ($routes as $r) foreach (explode('/', $r[0]) as $d) {
        $d = strtolower(trim($d));
        if ($d !== $p && count($dest) < 8) $dest[] = $d;
    }
    $kw = [
        'main' => array_values(array_unique(array_filter([
            "packers and movers in $p", "$p packers and movers", "movers and packers in $p", "best packers and movers in $p",
            $p !== $i ? "packers and movers $p $i" : '', "packers and movers near me in $p", "packers and movers $p charges", "packers and movers $p price list",
        ]))),
        'shifting' => ["home shifting in $p", "house shifting in $p", "household shifting $p", "office shifting in $p", "local shifting in $p", "shifting services in $p"],
        'vehicle' => ["car transport in $p", "car transport from $p", "car shifting from $p", "bike transport in $p", "bike transport from $p", "bike parcel from $p", "car carrier service $p"],
        'route' => [],
        'local' => ["$p me packers and movers", "$p mein ghar shift karna", "$p se car bhejna", "$p se bike bhejna", "$hindi पैकर्स एंड मूवर्स"],
    ];
    foreach ($dest as $d) {
        $kw['route'][] = "packers and movers $p to $d";
        $kw['route'][] = "car transport $p to $d";
    }
    return $kw;
}

function loc_url($slug) {
    return '/packers-and-movers-' . $slug;
}

// Default city page title, kept within the ~65 characters Google shows: the
// longest suffix that still fits, so long names like "Kalyan & Dombivli" are
// not truncated mid-phrase. A city's own 'title' always wins over this.
function loc_title($place) {
    $base = 'Packers and Movers in ' . $place;
    $suffixes = [
        ' — Home Shifting, Car & Bike Transport',
        ' — Home Shifting & Car Transport',
        ' — Shifting & Transport',
    ];
    foreach ($suffixes as $suffix) {
        if (mb_strlen($base . $suffix) <= 65) return $base . $suffix;
    }
    return $base;
}
