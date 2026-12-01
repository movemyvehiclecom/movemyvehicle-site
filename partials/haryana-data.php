<?php
// Haryana local SEO pages: one landing page per city at
// /packers-and-movers-{slug} (city.php) plus the state page
// /packers-and-movers-haryana. Each city carries its own short write-up so
// the pages are not copies of each other. Hisar is the focus city.
//
// Fields: name, district, about (unique intro), near (slugs of nearby towns),
// areas (well-known localities, optional), hindi (Hindi spelling for the
// Hinglish line), group (used to group links on the homepage and state page).

$haryanaGroups = [
    'hisar' => 'Hisar District',
    'west'  => 'Near Hisar (Fatehabad, Sirsa, Bhiwani)',
    'central' => 'Central Haryana',
    'gt'    => 'GT Road & North Haryana',
    'south' => 'NCR & South Haryana',
];

$haryanaCities = [
    'hisar' => [
        'name' => 'Hisar', 'district' => 'Hisar', 'hindi' => 'हिसार', 'group' => 'hisar',
        'title' => 'Packers and Movers in Hisar | Shifting, Car Transport & Storage',
        'desc' => 'Packers and movers in Hisar with a local office opposite Hisar Cantt: home and office shifting, car and bike transport, and storage. Free written quote.',
        'about' => 'Our Haryana office is opposite Hisar Cantt, so Hisar moves are handled by a local team. Hisar is one of Haryana\'s biggest cities, the district headquarters and a major steel and education centre, home to CCS Haryana Agricultural University, Guru Jambheshwar University and Hisar Cantonment. It sits on NH-9 (Delhi–Rohtak–Hisar–Sirsa), so road moves from Hisar to Delhi NCR, Punjab, Rajasthan and the rest of India are quick and regular.',
        'areas' => ['Model Town', 'Urban Estate', 'Sector 9-11', 'Sector 13', 'Sector 14', 'Sector 15', 'Sector 16-17', 'Sector 33', 'Patel Nagar', 'Rishi Nagar', 'Azad Nagar', 'Hisar Cantt', 'Auto Market', 'Industrial Area', 'Jindal Nagar'],
        'near' => ['hansi', 'barwala', 'uklana', 'adampur', 'narnaund', 'fatehabad', 'bhiwani', 'sirsa'],
        'local' => [
            ['Home Shifting in Hisar\'s Sectors and Colonies', 'Hisar is spread between the planned HUDA sectors and the older parts of the city, and each one needs a slightly different plan. In Sector 13, Sector 14 and Sector 9-11 we can usually park close to the gate and carry everything out in one run, while the narrow lanes of Model Town, Azad Nagar, Rishi Nagar and the older colonies near Hisar Cantt need a smaller vehicle to shuttle goods to the main road. Tell us your floor and whether a lift is available when you book, and the team arrives with the right number of packers, cartons and wrapping material.'],
            ['Car Transport from Hisar', 'Hisar sits on NH-9, the Delhi–Rohtak–Hisar–Sirsa highway, so car carriers reach the city easily and leave for Delhi NCR, Punjab, Rajasthan and the south without long detours. We photograph the car at your Hisar address before loading, note the fuel level and any existing marks, and move it on an open or closed carrier depending on what you choose. Doorstep pickup means you do not have to drive to Rohtak or Delhi to hand the vehicle over, and delivery is checked against the same condition report at the other end.'],
            ['Bike Transport and Student Moves from Hisar', 'Between Chaudhary Charan Singh Haryana Agricultural University, Guru Jambheshwar University and Lala Lajpat Rai University of Veterinary and Animal Sciences, Hisar has thousands of students and research staff arriving and leaving every session. Those moves are usually small: a bike, a mattress, a few cartons and a study table from a hostel or PG. We pack bikes with foam, bubble wrap and corrugated sheets, bring the fuel down to a safe level and send them by road as a parcel, either on their own or along with your household goods, so one booking covers everything.'],
            ['Hisar to Delhi NCR, Chandigarh and Beyond', 'The routes we run most often from Hisar are to Delhi, Gurugram and Noida along NH-9, to Chandigarh and Mohali through Jind and Patiala, and across the Rajasthan border towards Jaipur and Bikaner. Short NCR moves are normally loaded and delivered within a day, while Mumbai, Bengaluru and Hyderabad take several days by road. Because our Haryana office is opposite Hisar Cantt, a supervisor can come to your home for a survey before a big move instead of quoting blind over the phone.'],
            ['Sector 14, Azad Nagar and Model Town: Moving in Hisar\'s Busiest Localities', 'Three parts of Hisar account for a large share of our local bookings, and each one moves differently. Sector 14 is a planned HUDA sector with wide roads, so a full-size truck can usually stand at the house and a 2 or 3 BHK is packed and loaded in one run. Azad Nagar is denser, with narrower lanes and a lot of first- and second-floor portions, so we send extra hands for the stairs and, where the lane is tight, a smaller vehicle that shuttles goods out to the main road. Model Town is one of the older, established colonies, with large family homes full of heavy wooden furniture that is dismantled and wrapped before it moves. Mention your locality when you book and the crew comes prepared for it.'],
            ['Office, Shop and Commercial Shifting in Hisar', 'Along with households, we move offices, clinics, coaching centres, showrooms and shops across Hisar, and commercial goods from the Industrial Area, the Auto Market and the city\'s mandis. Before the move a supervisor visits to list what is going, then computers, files and fragile stock are packed and labelled desk by desk or shelf by shelf so they go back in the same order. Heavy items such as almirahs, safes, racks and machinery are wrapped or crated and loaded with the right equipment. Most office moves are done on a Sunday or overnight so you lose as little working time as possible, and you get a GST invoice for your accounts.'],
            ['Storage and Warehousing in Hisar', 'Sometimes the new house is not ready when the old one has to be handed back, or a transfer comes before the next posting is fixed. For those gaps we offer storage in Hisar: your goods are packed, listed on an inventory you sign, and kept until you ask for them, whether that is a couple of weeks or several months. Shop stock, office furniture and business goods can be stored the same way. Storage is charged by the volume of goods and the length of time, and we include it in the written quotation for your move so you know the full cost in advance. When you are ready, we deliver everything from storage to your new address in Hisar or any other city.'],
            ['Shifting in Hisar Sector 15, Sector 16-17, Sector 33 and Urban Estate', 'Moving within Hisar\'s newer sectors is usually the most straightforward job we do in the city. Sector 15, Sector 16-17, Sector 33 and Urban Estate have wide internal roads and plots set back from the lane, so a full-size truck can stand outside the house and a 2 or 3 BHK is packed and loaded in a single run. Most houses here are two or three storeys with an outside staircase rather than a lift, so the number of packers we send is decided by your floor rather than by the distance. A shift from one sector to another is normally packed, moved and unloaded the same day.'],
            ['Hisar Mein Ghar Shifting aur Saman Shifting Service', 'Hisar mein ek ghar se doosre ghar shift karna ho, kiraye ka kamra khali karna ho, ya poora saman doosre shehar le jaana ho, hamari team packing se le kar unloading tak sab kaam karti hai. Saman ko bubble wrap, corrugated sheet aur majboot carton mein pack kiya jata hai, furniture khol kar wapas joda jata hai, aur har carton par label lagta hai taaki naye ghar mein saman dhoondhna aasaan ho. Booking se pehle aapko likhit quotation milta hai, isliye baad mein koi extra charge nahi judta. हिसार में घर का सामान शिफ्ट करना हो या कार और बाइक दूसरे शहर भेजनी हो, फ्री कोटेशन के लिए हमें कॉल करें।'],
        ],
        'faqs' => [
            ['What decides the price of packers and movers in Hisar?', 'There is no fixed rate card. For a shift inside Hisar the price depends mainly on the size of the house, the floor and how close the vehicle can park. For an outstation move the distance, the volume of goods and whether you are also sending a car or bike matter most. We give you a written quotation before you book, free of charge, so nothing is added afterwards. Call ' . SITE_PHONE_DISPLAY . ' or use the quote form with your pickup sector and drop city.'],
            ['How do I choose the best packers and movers in Hisar?', 'Ask for a written quotation that shows packing material, labour, transport and insurance separately, check that the company has a GST number and a real address you can visit, and confirm how you will track your goods. Our Hisar office is opposite Hisar Cantt, so you are welcome to come and talk to us before you book anything.'],
            ['Do you shift goods within Hisar, for example from Sector 13 to Urban Estate?', 'Yes. Local shifting inside Hisar is one of our most common jobs, whether it is a single room from a PG, a 2 BHK in Sector 13 or Sector 9-11, or a shop in the Auto Market. Short local moves are usually finished in one day, and we bring the cartons and wrapping material with us.'],
            ['Are you affordable for a small move in Hisar, like a single room or a few items?', 'Yes. A small move is not charged as a full truck. For a single room, a PG, a few pieces of furniture or a bike and some cartons, you pay for the space, labour and packing actually used, and part-loads going to the same city can share a vehicle. Tell us the list of items and we give a written quotation for exactly that.'],
            ['Do you provide storage or warehousing in Hisar?', 'Yes. We can store your household goods, shop stock or office furniture in Hisar for a short gap between two houses or for several months. Everything is packed and listed on an inventory, storage is charged by volume and duration, and we deliver from storage to your new address in Hisar or any other city when you are ready.'],
            ['Can you shift an office or shop in Hisar without stopping our work?', 'Yes. We survey the premises first, pack and label computers, files and stock by desk or shelf, and usually move on a Sunday or overnight so your office or shop opens at the new address with little lost time. You get a GST invoice for the move.'],
            ['How long does house shifting in Hisar take for a 2 or 3 BHK?', 'A 2 or 3 BHK moving within Hisar is normally packed, loaded and unloaded in a single day, starting early in the morning. Houses in the newer sectors with wide roads go fastest, while an upper-floor portion with only an outside staircase needs more packers and a little more time. Tell us your floor and any narrow lane on the booking call so the team is sized correctly.'],
            ['Can you move household goods from Hisar to another city, such as Delhi, Jaipur or Chandigarh?', 'Yes. Home shifting from Hisar to Delhi NCR is usually completed in one to two days, and Jaipur and Chandigarh moves in about one to three days depending on the load and the route. Goods are packed and listed at your Hisar house, carried in a closed vehicle and unloaded at the new address, with a written quotation given before you book.'],
            ['Kya aap Hisar mein ghar ka saman shift karte ho?', 'Haan. Hisar ke har sector aur colony mein, jaise Sector 14, Azad Nagar, Model Town, Urban Estate aur Hisar Cantt, hum ghar ka saman pack karke shift karte hain. Local shifting aksar ek hi din mein ho jaati hai. Free quotation ke liye ' . SITE_PHONE_DISPLAY . ' par call karein ya WhatsApp karein.'],
        ],
    ],
    'hansi' => [
        'name' => 'Hansi', 'district' => 'Hisar', 'hindi' => 'हांसी', 'group' => 'hisar',
        'about' => 'Hansi is a historic town in Hisar district, known for the old Asigarh Fort, and lies on NH-9 between Hisar and Rohtak. We handle household shifting, shop and office moves, and car and bike transport from Hansi to anywhere in India.',
        'near' => ['hisar', 'narnaund', 'meham', 'bhiwani', 'barwala', 'jind'],
        'local' => [
            ['Home Shifting in Hansi, Handled from Our Hisar Office', 'Hansi is a short drive from our Haryana office opposite Hisar Cantt, so Hansi moves are handled by the same local team, and a supervisor can come for a survey before a big move instead of quoting over the phone. Inside the old town around the fort the lanes are narrow, so a smaller vehicle carries goods out to the main road; the newer colonies usually let a truck reach the gate.'],
            ['Hansi Se Ghar Shift Karna', 'Hansi se Hisar, Rohtak, Delhi ya kisi aur shehar mein ghar shift karna ho, to hamari team packing se unloading tak sab sambhalti hai. Car aur bike bhi saath mein bhej sakte hain, aur booking se pehle likhit quotation milta hai.'],
            ['Hansi to Delhi NCR and Beyond on NH-9', 'Hansi sits on NH-9 between Hisar and Rohtak, so the road to Delhi NCR is direct and most household moves from Hansi reach Delhi, Gurugram or Noida the same day or the next. Cars and bikes can travel with your household goods or on their own carrier to any city in India.'],
        ],
        'faqs' => [
            ['Can someone come to my house in Hansi for a survey?', 'Yes. Our office is in Hisar, close to Hansi, so a supervisor can visit before a big move and give you a written quotation.'],
            ['Can you send a bike or a car from Hansi to another city?', 'Yes. A bike is packed and can travel with your household goods or on its own, and a car goes on a carrier with doorstep pickup in Hansi. Both can be covered by transit insurance.'],
            ['How long does a move from Hansi to Delhi take?', 'Hansi to Delhi NCR is usually loaded and delivered the same day or the next morning, depending on when loading finishes.'],
        ],
    ],
    'barwala' => [
        'name' => 'Barwala', 'district' => 'Hisar', 'hindi' => 'बरवाला', 'group' => 'hisar',
        'about' => 'Barwala is a growing town in Hisar district on the road between Hisar and Kaithal. Families and traders here use us for home shifting, mandi and shop goods transport, and moving cars and bikes to other states.',
        'near' => ['hisar', 'uklana', 'hansi', 'narnaund', 'tohana', 'jind'],
        'local' => [
            ['Home and Mandi Goods Shifting in Barwala', 'Barwala is close to our Hisar office, so moves here are handled by our local team. Along with family homes we move shop stock and mandi traders\' goods, packed so they stay dry and in order. Village addresses around Barwala are planned with a vehicle that can reach the lane.'],
            ['Routes from Barwala', 'From Barwala, goods go easily to Hisar, to Kaithal and Kurukshetra in the north, and down to Delhi NCR. Local moves to Hisar are usually same-day jobs, and cars and bikes can travel with your household goods.'],
        ],
        'faqs' => [
            ['Do you move shop or mandi goods from Barwala?', 'Yes. We pack stock with a list and move it to your new shop or godown, usually outside your working hours.'],
            ['Is there a local team near Barwala?', 'Yes. Our Haryana office is opposite Hisar Cantt, close to Barwala.'],
        ],
    ],
    'uklana' => [
        'name' => 'Uklana', 'district' => 'Hisar', 'hindi' => 'उकलाना', 'group' => 'hisar',
        'about' => 'Uklana Mandi is a market town in Hisar district between Hisar, Barwala and Tohana. We pick up household goods, vehicles and commercial goods from Uklana and nearby villages and deliver them anywhere in India.',
        'near' => ['barwala', 'hisar', 'tohana', 'narwana', 'fatehabad'],
        'local' => [
            ['Shifting from Uklana Mandi and Nearby Villages', 'Uklana is a market town, and many of our bookings here come from the villages around it. We confirm the approach road to the house before sending a vehicle, pack heavy furniture and trunks properly, and label every carton. Our Hisar office is close by, so the same local team handles the move.'],
            ['Cars, Bikes and Long-Distance Moves from Uklana', 'Households, cars and bikes from Uklana are delivered to Hisar, Chandigarh, Delhi NCR and anywhere in India. A bike can travel with your household goods in one booking, which usually costs less than sending it separately.'],
        ],
        'faqs' => [
            ['Do you pick up from villages around Uklana?', 'Yes. Share the village name and road so we send a vehicle that can reach the house.'],
            ['Can I send only a bike from Uklana?', 'Yes. Bikes are packed in foam and corrugated sheets and sent on their own or with your household goods.'],
        ],
    ],
    'adampur' => [
        'name' => 'Adampur', 'district' => 'Hisar', 'hindi' => 'आदमपुर', 'group' => 'hisar',
        'about' => 'Adampur Mandi lies west of Hisar towards the Rajasthan border. We provide packing and moving, car transport and bike transport from Adampur and surrounding villages, with doorstep pickup.',
        'near' => ['hisar', 'fatehabad', 'siwani', 'bhattu-kalan', 'hansi'],
        'local' => [
            ['Home Shifting in Adampur Mandi', 'Adampur is close to our Hisar office, so moves here are handled by our own local team, with a survey visit before larger moves. We pack furniture, kitchen items and trunks in proper material and use a smaller vehicle where the lane to the house is narrow.'],
            ['From Adampur to Hisar, Rajasthan and the Rest of India', 'Adampur lies west of Hisar towards the Rajasthan border, so moves go both ways: east to Hisar and Delhi NCR and west towards Rajasthan. Local moves to Hisar are usually finished the same day, and cars and bikes can travel with your household goods.'],
        ],
        'faqs' => [
            ['Do you move goods from Adampur to Rajasthan?', 'Yes. We deliver from Adampur to Rajasthan and every other state, with transit insurance on request.'],
            ['Can you do a survey at my house in Adampur?', 'Yes. Our Hisar office is nearby, so a supervisor can visit before a big move.'],
        ],
    ],
    'narnaund' => [
        'name' => 'Narnaund', 'district' => 'Hisar', 'hindi' => 'नारनौंद', 'group' => 'hisar',
        'about' => 'Narnaund is a town in Hisar district between Hansi and Jind. Whether you are moving a full house or sending a car or bike to another city, we arrange pickup from Narnaund and nearby villages.',
        'near' => ['hansi', 'hisar', 'jind', 'barwala', 'meham'],
        'local' => [
            ['Home Shifting in Narnaund and Nearby Villages', 'Narnaund lies between Hansi and Jind, and a lot of our bookings here are from the villages around it. We check the road to the house first, pack heavy furniture and trunks properly for long journeys, and label every carton. Our Hisar office is within easy reach, so the move is handled by our local team.'],
            ['Routes from Narnaund', 'From Narnaund goods go to Hansi and Hisar, to Jind and Rohtak, and on to Delhi NCR and the rest of India. Cars and bikes can travel with your household goods or on their own.'],
        ],
        'faqs' => [
            ['Do you cover the villages around Narnaund?', 'Yes. Tell us the village and the road to the house so we send the right vehicle.'],
            ['How long does a move from Narnaund to Delhi take?', 'Most moves from Narnaund to Delhi NCR are delivered the same day or the next, depending on loading time.'],
        ],
    ],
    'fatehabad' => [
        'name' => 'Fatehabad', 'district' => 'Fatehabad', 'hindi' => 'फतेहाबाद', 'group' => 'west',
        'about' => 'Fatehabad is a district headquarters on NH-9 between Hisar and Sirsa. We move homes, offices and vehicles from Fatehabad to Delhi NCR, Chandigarh, Punjab, Rajasthan and every major city in India.',
        'near' => ['hisar', 'tohana', 'ratia', 'bhattu-kalan', 'sirsa', 'adampur'],
        'local' => [
            ['Home Shifting in Fatehabad', 'Fatehabad is a district headquarters on NH-9, with planned sectors and colonies alongside the older town. In the colonies a truck can usually reach the gate; in the older lanes we use a smaller vehicle. We dismantle and wrap furniture, pack the kitchen and fragile items in cartons, and label each one by room.'],
            ['Government Transfer Moves from Fatehabad', 'As a district headquarters Fatehabad has many government employees on transfer. We pack with proper material, make an inventory and give a GST invoice for your claim, and can store goods if the new house is not ready.'],
            ['Fatehabad to Hisar, Sirsa, Delhi and Punjab', 'On NH-9 between Hisar and Sirsa, Fatehabad is easy to load for Delhi NCR in one direction and Sirsa and Punjab in the other. Moves to Hisar are usually same-day jobs, and Delhi NCR is usually delivered within a day or so.'],
        ],
        'faqs' => [
            ['Do you handle government transfer moves from Fatehabad?', 'Yes. We provide an inventory, a GST invoice and the transport documents needed for reimbursement.'],
            ['Do you also cover Tohana, Ratia and Bhattu Kalan?', 'Yes. We pick up from every town in Fatehabad district and the villages around them.'],
        ],
    ],
    'tohana' => [
        'name' => 'Tohana', 'district' => 'Fatehabad', 'hindi' => 'टोहाना', 'group' => 'west',
        'about' => 'Tohana is a busy town in Fatehabad district close to the Punjab border. We handle home shifting, shop and godown goods, and car and bike transport from Tohana, with careful packing for long-distance moves.',
        'near' => ['fatehabad', 'uklana', 'ratia', 'narwana', 'barwala', 'hisar'],
        'local' => [
            ['Home, Shop and Godown Shifting in Tohana', 'Tohana is a busy trading town, so along with family homes we move shop stock and godown goods. Stock is packed with a list so it reaches the new place in order, and heavy items are loaded with enough hands. Village addresses around Tohana are planned with a vehicle that can reach the lane.'],
            ['Tohana to Punjab, Hisar and Delhi NCR', 'Tohana is close to the Punjab border, so moves go north into Punjab and Chandigarh as easily as south to Hisar and Delhi NCR. Cars and bikes can travel with your household goods or on their own carrier.'],
        ],
        'faqs' => [
            ['Can you move godown stock from Tohana?', 'Yes. We pack and list the stock and move it to your new godown or shop, usually outside working hours.'],
            ['Do you deliver from Tohana to Punjab?', 'Yes. We deliver to every city in Punjab and the rest of India.'],
        ],
    ],
    'ratia' => [
        'name' => 'Ratia', 'district' => 'Fatehabad', 'hindi' => 'रतिया', 'group' => 'west',
        'about' => 'Ratia is a town in Fatehabad district near the Ghaggar river and the Punjab border. We pick up household goods and vehicles from Ratia and nearby villages for delivery anywhere in India.',
        'near' => ['fatehabad', 'tohana', 'sirsa', 'bhattu-kalan'],
        'local' => [
            ['Home Shifting in Ratia and Nearby Villages', 'Many of our Ratia bookings come from the villages near the Ghaggar and the Punjab border as much as from the town itself. We check the approach road before sending a vehicle, pack furniture and trunks properly, and label every carton.'],
            ['Routes from Ratia', 'From Ratia, goods go to Fatehabad and Hisar, into Punjab, and on to Delhi NCR and the rest of India. Cars and bikes can travel with your household goods.'],
        ],
        'faqs' => [
            ['Do you pick up from villages around Ratia?', 'Yes. Share the village name and road so we send a vehicle that can reach the house.'],
            ['Can I send a car from Ratia to another city?', 'Yes. Cars go on a carrier with doorstep pickup and a condition report.'],
        ],
    ],
    'bhattu-kalan' => [
        'name' => 'Bhattu Kalan', 'district' => 'Fatehabad', 'hindi' => 'भट्टू कलां', 'group' => 'west',
        'about' => 'Bhattu Kalan is a town in Fatehabad district between Fatehabad and Adampur. We provide doorstep packing, home shifting and car and bike transport for families moving from Bhattu Kalan.',
        'near' => ['fatehabad', 'adampur', 'hisar', 'ratia'],
        'local' => [
            ['Home Shifting in Bhattu Kalan', 'Bhattu Kalan lies between Fatehabad and Adampur, within easy reach of our Hisar office. We pack household goods in proper material, use a smaller vehicle where the lane to the house is narrow, and label every carton for easy unpacking.'],
            ['Cars, Bikes and Long-Distance Moves', 'From Bhattu Kalan we deliver households, cars and bikes to Hisar, Fatehabad, Delhi NCR, Rajasthan and anywhere in India, with transit insurance on request.'],
        ],
        'faqs' => [
            ['Is there a local team near Bhattu Kalan?', 'Yes. Our Haryana office is opposite Hisar Cantt, and our team covers Bhattu Kalan and the villages around it.'],
            ['Can you send a bike from Bhattu Kalan?', 'Yes. Bikes are packed and sent on their own or with your household goods.'],
        ],
    ],
    'sirsa' => [
        'name' => 'Sirsa', 'district' => 'Sirsa', 'hindi' => 'सिरसा', 'group' => 'west',
        'about' => 'Sirsa is a district headquarters in western Haryana on NH-9, known for cotton and for Chaudhary Devi Lal University. We move homes, offices, cars and bikes from Sirsa to Delhi NCR, Punjab, Rajasthan and all over India.',
        'near' => ['dabwali', 'ellenabad', 'rania', 'fatehabad', 'ratia', 'hisar'],
        'desc' => 'Packers and movers in Sirsa: home shifting, government and university staff transfers, cotton trade goods, plus car and bike transport from Sirsa across India.',
        'local' => [
            ['Home Shifting in Sirsa', 'Sirsa has planned sectors and colonies alongside an older town centre. Where a truck can reach the gate we load directly; in the tighter lanes a smaller vehicle shuttles goods to the main road. Furniture is dismantled and wrapped, fragile items go in cartons, and everything is labelled by room.'],
            ['Transfer and University Staff Moves', 'As a district headquarters with Chaudhary Devi Lal University and many government offices, Sirsa sees regular transfers and staff moves. We make an inventory, provide a GST invoice for claims, and can hold goods in storage if the next house is not ready.'],
            ['Sirsa Se Ghar Shift Karna', 'Sirsa se Delhi, Punjab ya Rajasthan ghar ka saman, car ya bike bhejni ho, to hamari team packing se unloading tak sab sambhalti hai. Booking se pehle likhit quotation milta hai, aur Bilty (LR) number se aap shipment track kar sakte hain.'],
            ['Sirsa to Delhi NCR, Punjab and Rajasthan', 'Sirsa is on NH-9, the road through Fatehabad and Hisar to Delhi NCR, and close to both Punjab and Rajasthan. Moves to Hisar and Fatehabad are usually same-day jobs, Delhi NCR usually a day or so, and cars travel on open or closed carriers.'],
        ],
        'faqs' => [
            ['How long does a move from Sirsa to Delhi take?', 'Sirsa to Delhi NCR along NH-9 is usually loaded one day and delivered the same evening or the next day.'],
            ['Do you cover Ellenabad, Rania and Dabwali?', 'Yes. We pick up from every town in Sirsa district and the villages around them.'],
            ['Can I send my bike or car from Sirsa to another city without moving house?', 'Yes. A car goes on an open or closed carrier from your Sirsa address, and a bike is packed in foam and corrugated sheets and sent on its own. Both can be insured in transit, and the written quotation lists each charge.'],
        ],
    ],
    'dabwali' => [
        'name' => 'Mandi Dabwali', 'district' => 'Sirsa', 'hindi' => 'मंडी डबवाली', 'group' => 'west',
        'about' => 'Mandi Dabwali is a border town in Sirsa district on NH-9 where Haryana meets Punjab and Rajasthan. We handle interstate household shifting and vehicle transport from Dabwali with proper paperwork.',
        'near' => ['sirsa', 'ellenabad', 'rania'],
        'local' => [
            ['Interstate Moves from Mandi Dabwali', 'Dabwali sits on the Haryana–Punjab border close to Rajasthan, so many moves from here cross a state line on the first day. We prepare the documents needed for an interstate move, pack properly for the distance, and give you a Bilty (LR) number to track the shipment.'],
            ['Home and Shop Shifting in Dabwali', 'Along with family homes, we move shop stock and trade goods in Dabwali, packed with a list so they arrive in order. Cars and bikes can travel with your household goods to any city.'],
        ],
        'faqs' => [
            ['Can you move goods from Dabwali into Punjab or Rajasthan?', 'Yes. Interstate moves are routine for us, with documents and tracking for every shipment.'],
            ['Do you move shop goods from Mandi Dabwali?', 'Yes. We pack and list the stock and move it to your new shop or godown.'],
        ],
    ],
    'ellenabad' => [
        'name' => 'Ellenabad', 'district' => 'Sirsa', 'hindi' => 'ऐलनाबाद', 'group' => 'west',
        'about' => 'Ellenabad is a town in Sirsa district near the Rajasthan border. We arrange doorstep pickup for home shifting and car and bike transport from Ellenabad and surrounding villages.',
        'near' => ['sirsa', 'rania', 'dabwali'],
        'local' => [
            ['Home Shifting in Ellenabad', 'Ellenabad is near the Rajasthan border, and many of our bookings come from the villages around it. We check the road to the house, pack heavy furniture and trunks for long journeys, and label each carton.'],
            ['Routes from Ellenabad', 'Goods from Ellenabad go to Sirsa, Hisar and Delhi NCR, into Rajasthan, and on to anywhere in India. Cars and bikes can travel with your household goods.'],
        ],
        'faqs' => [
            ['Do you pick up from villages around Ellenabad?', 'Yes. Share the village and the road so we send the right vehicle.'],
            ['Can you deliver from Ellenabad to Rajasthan?', 'Yes. We deliver to every city in Rajasthan and the rest of India.'],
        ],
    ],
    'rania' => [
        'name' => 'Rania', 'district' => 'Sirsa', 'hindi' => 'रानियां', 'group' => 'west',
        'about' => 'Rania is a town in Sirsa district between Sirsa and Ellenabad. Families here use us for packing and moving and for sending cars and bikes to other cities.',
        'near' => ['sirsa', 'ellenabad', 'dabwali'],
        'local' => [
            ['Home Shifting in Rania', 'Rania lies between Sirsa and Ellenabad. We move family homes from the town and nearby villages, packing furniture, kitchen items and trunks properly and using a smaller vehicle where the lane to the house is narrow.'],
            ['Cars, Bikes and Long-Distance Moves from Rania', 'From Rania we deliver households, cars and bikes to Sirsa, Hisar, Delhi NCR, Punjab, Rajasthan and the rest of India, with transit insurance on request.'],
        ],
        'faqs' => [
            ['Do you cover the villages around Rania?', 'Yes. Tell us the village and road so we send a vehicle that can reach the house.'],
            ['Can I send a car from Rania?', 'Yes. Cars go on a carrier with doorstep pickup and a condition report.'],
        ],
    ],
    'bhiwani' => [
        'name' => 'Bhiwani', 'district' => 'Bhiwani', 'hindi' => 'भिवानी', 'group' => 'west',
        'about' => 'Bhiwani is a district headquarters south of Hisar, famous for its boxers and many defence families. We provide house shifting, transfer moves for government and defence staff, and car and bike transport from Bhiwani.',
        'near' => ['hisar', 'hansi', 'charkhi-dadri', 'loharu', 'siwani', 'rohtak'],
        'desc' => 'Packers and movers in Bhiwani: home shifting, defence and government transfer moves, student moves, plus car and bike transport from Bhiwani across India.',
        'local' => [
            ['Home Shifting in Bhiwani', 'Bhiwani has newer sectors and colonies alongside an old town with narrow lanes. In the colonies a truck can usually reach the gate; in the old town a smaller vehicle carries goods out to the road. We dismantle and wrap furniture, pack the kitchen and fragile items in cartons, and label each one by room.'],
            ['Defence and Government Transfer Moves', 'Bhiwani has many defence and government families, so transfers make up a lot of our work here. We pack with proper material, make an inventory, give a GST invoice for your claim, and can keep goods in storage if the next posting\'s house is not ready. Our Hisar office is close by, so a supervisor can survey before the move.'],
            ['Bhiwani Se Ghar Shift Karna', 'Bhiwani se ghar ka saman, car ya bike dusre shehar bhejna ho to hamari team survey se le kar unloading tak sab sambhalti hai. Delhi, Gurugram, Jaipur ya Chandigarh jaisi jagah ke liye pehle free written quotation lein, jisme packing, labour, transport aur insurance alag-alag likhe hon. Chhote move ke liye part-load bhi mil jata hai.'],
            ['Bhiwani to Delhi NCR, Hisar and Rohtak', 'From Bhiwani the busiest runs are to Hisar and Rohtak, down to Delhi NCR and Gurugram, and towards Rajasthan. Haryana moves are usually same-day jobs, and Delhi NCR is usually delivered within a day.'],
        ],
        'faqs' => [
            ['Do you handle defence transfer moves from Bhiwani?', 'Yes. Transfer moves come with an inventory, a GST invoice and storage if needed.'],
            ['Can you send a bike or car from Bhiwani to another city?', 'Yes. A bike is packed in foam and corrugated sheets and sent by road, and a car goes on an open or closed carrier with doorstep pickup in Bhiwani. Both can be covered by transit insurance on request.'],
            ['Do you cover Loharu, Siwani and Charkhi Dadri too?', 'Yes. We pick up from every town around Bhiwani and the villages near them.'],
        ],
    ],
    'loharu' => [
        'name' => 'Loharu', 'district' => 'Bhiwani', 'hindi' => 'लोहारू', 'group' => 'west',
        'about' => 'Loharu is a town in Bhiwani district close to the Rajasthan border. We pick up household goods and vehicles from Loharu for delivery across Haryana, Rajasthan, Delhi NCR and the rest of India.',
        'near' => ['bhiwani', 'siwani', 'charkhi-dadri', 'narnaul'],
        'local' => [
            ['Home Shifting in Loharu', 'Loharu is close to the Rajasthan border, and many of our bookings come from the villages around it. We check the approach road before sending a vehicle, pack heavy furniture and trunks properly, and label every carton.'],
            ['Routes from Loharu', 'From Loharu goods go to Bhiwani and Hisar, towards Rajasthan, and down to Delhi NCR and the rest of India. Cars and bikes can travel with your household goods.'],
        ],
        'faqs' => [
            ['Do you deliver from Loharu to Rajasthan?', 'Yes. We deliver to every city in Rajasthan and the rest of India.'],
            ['Do you pick up from villages near Loharu?', 'Yes. Share the village and road so we send the right vehicle.'],
        ],
    ],
    'siwani' => [
        'name' => 'Siwani', 'district' => 'Bhiwani', 'hindi' => 'सिवानी', 'group' => 'west',
        'about' => 'Siwani is a town in Bhiwani district between Hisar and Loharu. We arrange doorstep packing, home shifting and car and bike transport from Siwani and nearby villages.',
        'near' => ['bhiwani', 'loharu', 'adampur', 'hisar'],
        'local' => [
            ['Home Shifting in Siwani', 'Siwani lies between Hisar and Loharu, within reach of our Hisar office. We move family homes from the town and nearby villages, pack furniture and trunks properly and use a smaller vehicle where the lane is narrow.'],
            ['Cars, Bikes and Long-Distance Moves from Siwani', 'From Siwani we deliver households, cars and bikes to Hisar, Bhiwani, Delhi NCR, Rajasthan and anywhere in India, with transit insurance on request.'],
        ],
        'faqs' => [
            ['Is there a local team near Siwani?', 'Yes. Our Haryana office is opposite Hisar Cantt and our team covers Siwani and the villages around it.'],
            ['Can I send a bike from Siwani?', 'Yes. Bikes are packed and sent on their own or with your household goods.'],
        ],
    ],
    'charkhi-dadri' => [
        'name' => 'Charkhi Dadri', 'district' => 'Charkhi Dadri', 'hindi' => 'चरखी दादरी', 'group' => 'west',
        'about' => 'Charkhi Dadri is one of Haryana\'s newest district headquarters, between Bhiwani and Jhajjar. We handle house shifting and car and bike transport from Charkhi Dadri to any city in India.',
        'near' => ['bhiwani', 'jhajjar', 'loharu', 'rewari', 'rohtak'],
        'local' => [
            ['Home Shifting in Charkhi Dadri', 'Charkhi Dadri became a district headquarters in 2016 and has been growing since, with new colonies around the older town. We pack and move family homes from both, using a smaller vehicle where lanes are tight, and label every carton by room.'],
            ['Transfer Moves and Routes from Charkhi Dadri', 'New district offices mean regular government transfers in and out of Charkhi Dadri. We provide an inventory and a GST invoice for claims, and deliver to Bhiwani, Rohtak, Delhi NCR and anywhere in India. Cars and bikes can travel with your household goods.'],
        ],
        'faqs' => [
            ['Do you handle government transfer moves from Charkhi Dadri?', 'Yes. We give an inventory, a GST invoice and transport documents for your claim.'],
            ['How long does a move from Charkhi Dadri to Delhi take?', 'Most moves from Charkhi Dadri to Delhi NCR are delivered the same day or the next.'],
        ],
    ],
    'jind' => [
        'name' => 'Jind', 'district' => 'Jind', 'hindi' => 'जींद', 'group' => 'central',
        'about' => 'Jind is a district headquarters and railway junction in the heart of Haryana, well connected to Hisar, Rohtak, Kaithal and Panipat. We move homes, offices and vehicles from Jind to every part of India.',
        'near' => ['narwana', 'safidon', 'narnaund', 'rohtak', 'kaithal', 'hansi', 'hisar'],
        'desc' => 'Packers and movers in Jind: home shifting, government transfer moves, plus car and bike transport from Jind to Delhi NCR, Chandigarh, Hisar and across India.',
        'local' => [
            ['Home Shifting in Jind', 'Jind has planned sectors alongside an older city centre. In the sectors a truck can usually reach the gate, while the older lanes need a smaller vehicle to bring goods out to the road. We dismantle and wrap furniture, pack the kitchen and fragile items in cartons, and label each one by room.'],
            ['Government Transfer Moves from Jind', 'As a district headquarters in the middle of Haryana, Jind sees steady government transfers. We pack with proper material, make an inventory and give a GST invoice for your claim, with storage available if the next house is not ready.'],
            ['Jind Se Ghar Shift Karna', 'Jind se Delhi, Chandigarh ya kisi bhi shehar mein ghar shift karna ho, to hamari team packing, loading aur unloading sab sambhalti hai. Car aur bike bhi saath bhej sakte hain, aur booking se pehle free quotation milta hai.'],
            ['Jind to Delhi, Chandigarh and the Rest of India', 'Jind is a railway junction and road hub connected to Rohtak, Hisar, Kaithal and Panipat, so moves leave easily in every direction. Haryana moves are usually same-day jobs, Delhi NCR and Chandigarh usually within a day, and cars travel on open or closed carriers.'],
        ],
        'faqs' => [
            ['Do you shift goods within Jind?', 'Yes. Local moves inside Jind are usually finished in one day with our own cartons and wrapping material.'],
            ['Do you cover Narwana and Safidon too?', 'Yes. We pick up from every town in Jind district and the villages around them.'],
            ['Can you move a student or a single room from Jind to Chandigarh or Delhi?', 'Yes. A few cartons, a bed and a cycle or bike can go as a part load with a written quotation for that load only, so you do not pay for a full truck.'],
        ],
    ],
    'narwana' => [
        'name' => 'Narwana', 'district' => 'Jind', 'hindi' => 'नरवाना', 'group' => 'central',
        'about' => 'Narwana is a railway junction town in Jind district on the way to Punjab. We provide packing and moving, plus car and bike transport, from Narwana and surrounding villages.',
        'near' => ['jind', 'tohana', 'uklana', 'kaithal'],
        'local' => [
            ['Home Shifting in Narwana', 'Narwana is a railway junction town in Jind district on the way to Punjab. We move family homes from the town and the villages around it, packing furniture and trunks properly and using a smaller vehicle where the lane to the house is narrow.'],
            ['Routes from Narwana', 'From Narwana goods go north into Punjab and Chandigarh, south to Jind and Delhi NCR, and west to Hisar. Cars and bikes can travel with your household goods.'],
        ],
        'faqs' => [
            ['Do you deliver from Narwana to Punjab?', 'Yes. We deliver to every city in Punjab and the rest of India.'],
            ['Do you pick up from villages around Narwana?', 'Yes. Share the village and road so we send the right vehicle.'],
        ],
    ],
    'safidon' => [
        'name' => 'Safidon', 'district' => 'Jind', 'hindi' => 'सफीदों', 'group' => 'central',
        'about' => 'Safidon is a town in Jind district between Jind and Panipat. We arrange doorstep pickup for home shifting and vehicle transport from Safidon.',
        'near' => ['jind', 'panipat', 'karnal'],
        'local' => [
            ['Home Shifting in Safidon', 'Safidon lies between Jind and Panipat. We pack and move family homes from the town and nearby villages, using proper material for furniture and fragile items and a smaller vehicle where the lane is narrow.'],
            ['Routes from Safidon', 'From Safidon goods go to Jind and Panipat, onto NH-44 towards Delhi NCR and Chandigarh, and anywhere in India. Cars and bikes can travel with your household goods.'],
        ],
        'faqs' => [
            ['How long does a move from Safidon to Delhi take?', 'Most moves from Safidon to Delhi NCR are delivered the same day or the next.'],
            ['Do you cover villages around Safidon?', 'Yes. Tell us the village and road so we send a vehicle that can reach the house.'],
        ],
    ],
    'rohtak' => [
        'name' => 'Rohtak', 'district' => 'Rohtak', 'hindi' => 'रोहतक', 'group' => 'central',
        'about' => 'Rohtak is a major city on NH-9, home to Maharshi Dayanand University and PGIMS, about two hours from Delhi. We handle household shifting, office relocation and car and bike transport from Rohtak.',
        'title' => 'Packers and Movers in Rohtak — Home Shifting & Car Transport',
        'desc' => 'Packers and movers in Rohtak: home shifting from Model Town, DLF Colony and the HUDA sectors, plus car and bike transport to Delhi NCR and across India.',
        'areas' => ['Model Town', 'Sector 1', 'Sector 2', 'Sector 3', 'Sector 6', 'Sector 14', 'Shivaji Colony', 'Prem Nagar', 'DLF Colony', 'Subhash Nagar', 'Delhi Road', 'Jhajjar Road'],
        'near' => ['meham', 'jhajjar', 'bahadurgarh', 'sonipat', 'jind', 'bhiwani', 'hisar'],
        'local' => [
            ['Home Shifting in Rohtak\'s Sectors and Colonies', 'Rohtak has two very different kinds of address, and we plan the move around which one you live in. The HUDA sectors — Sector 1, 2, 3, 6 and 14 — and DLF Colony have wide roads where a full truck can reach the gate, so loading is quick. Older colonies such as Model Town, Shivaji Colony, Prem Nagar and Subhash Nagar have tighter lanes, so we bring a smaller vehicle and shuttle to the main road. Either way the packing is the same: bubble wrap and foam for fragile items, corrugated sheets on furniture edges, and labelled cartons for the kitchen.'],
            ['Car Transport from Rohtak', 'Rohtak lies on NH-9 between Delhi and Hisar, which makes it one of the easier Haryana cities for car carriers to serve. We come to your address in Rohtak, record the car\'s condition with photographs, and load it on an open carrier or a closed one if you prefer the car covered. Bikes are packed separately with foam and corrugated sheets. The same condition report is checked at delivery, and transit insurance covers the vehicle on the road, so you are not driving a long route yourself after a transfer.'],
            ['Rohtak to Delhi NCR Shifting', 'Rohtak to Delhi, Gurugram, Noida and Faridabad is our busiest route from the city. The run into Delhi along NH-9 is short enough that most household moves are packed, loaded and delivered inside a day, and small shifts can be finished in a single trip. Timing matters more than distance here: we try to start early so the vehicle clears the city before peak traffic and so the unloading team can finish at your new address the same evening. For destinations further out, such as Jaipur, Lucknow or Mumbai, you get an estimated transit window with your quotation.'],
            ['Packers and Movers Near Rohtak: Sampla, Kalanaur, Lakhan Majra and Meham', 'We pick up from the towns and villages around Rohtak as well as from the city itself. Sampla on the Delhi side, Kalanaur, Lakhan Majra and the smaller villages across Rohtak district are handled by the same crew that works in the city, and so are Meham, Jhajjar and Bahadurgarh next door. For a village address we check first how close a full-size truck can get; where the approach road is narrow we load into a smaller vehicle at the house and transfer to the main truck on the highway. Tell us the village name when you call and the pickup is arranged the same way as for a city address.'],
            ['Student, PG and Hostel Moves Near MDU and IIM Rohtak', 'Maharshi Dayanand University, PGIMS and IIM Rohtak bring students, doctors and faculty into the city every year, and a lot of our Rohtak bookings are small moves rather than full houses: a bike, a mattress, a cupboard and a few cartons from a hostel or PG room. These are charged on the volume actually moved, not on a full-truck basis, and we can combine a bike with a few boxes in one booking. Rohtak mein hostel ya PG ka chhota saman bhi hum uthate hain — bas list bata dein.'],
            ['Rohtak Se Ghar Shift Karna', 'Rohtak se Delhi, Hisar, Chandigarh ya kisi bhi shehar ghar ka saman, car ya bike bhejni ho, to hamari team packing se unloading tak sab sambhalti hai. Model Town, DLF Colony ya kisi sector se pickup ho, booking se pehle free written quotation milta hai.'],
        ],
        'faqs' => [
            ['How long does a Rohtak to Delhi or Gurugram shift take?', 'Rohtak to Delhi or Gurugram is a short run on NH-9, so a normal household move is usually packed, loaded and delivered the same day, or by the next morning if packing finishes late. We confirm the exact day when you book and you can follow the vehicle with your Bilty (LR) number.'],
            ['Can you move just a bike and a few boxes from a PG near MDU?', 'Yes. Small moves are very common in Rohtak because of MDU, PGIMS and IIM Rohtak. A bike with a mattress and a few cartons is charged on the space it actually takes, and the bike is packed with foam and corrugated sheets before loading.'],
            ['Do you handle transfer moves for government, PGIMS and police staff from Rohtak?', 'Yes. Transfer moves are a regular part of our Rohtak work. We pack with proper material, label the cartons room by room, and give you an invoice and the transport documents you need for a reimbursement or transfer claim.'],
            ['Can you send my car or bike from Rohtak without moving the whole house?', 'Yes. A car goes on a carrier from your Rohtak address and a bike is packed as a parcel, each with a Bilty (LR) number for tracking. Both can travel on their own, or alongside household goods on the same booking.'],
        ],
    ],
    'meham' => [
        'name' => 'Meham', 'district' => 'Rohtak', 'hindi' => 'महम', 'group' => 'central',
        'about' => 'Meham is a town in Rohtak district on NH-9 between Rohtak and Hansi. We provide packing, moving and vehicle transport from Meham and nearby villages.',
        'near' => ['rohtak', 'hansi', 'narnaund', 'bhiwani', 'hisar'],
        'local' => [
            ['Home Shifting in Meham', 'Meham is on NH-9 between Rohtak and Hansi. We move family homes from the town and the villages around it, pack furniture and trunks properly and label every carton for easy unpacking.'],
            ['Meham to Rohtak, Hisar and Delhi NCR', 'Being on NH-9, Meham is easy to load for Rohtak and Delhi NCR in one direction and Hansi and Hisar in the other. Most moves to Delhi NCR are delivered the same day or the next, and cars and bikes can travel with your household goods.'],
        ],
        'faqs' => [
            ['How long does a move from Meham to Delhi take?', 'Meham to Delhi NCR along NH-9 is usually delivered the same day or the next morning.'],
            ['Do you pick up from villages around Meham?', 'Yes. Share the village and road so we send the right vehicle.'],
        ],
    ],
    'kaithal' => [
        'name' => 'Kaithal', 'district' => 'Kaithal', 'hindi' => 'कैथल', 'group' => 'central',
        'about' => 'Kaithal is a district headquarters between Jind, Kurukshetra and the Punjab border. We move homes, shops and vehicles from Kaithal to Delhi NCR, Chandigarh and the rest of India.',
        'near' => ['kurukshetra', 'jind', 'narwana', 'karnal'],
        'desc' => 'Packers and movers in Kaithal: home shifting, shop and mandi goods, government transfer moves, plus car and bike transport from Kaithal across India.',
        'local' => [
            ['Home Shifting in Kaithal', 'Kaithal has newer sectors and colonies alongside an older town with tight lanes. Where a truck can reach the gate we load directly; elsewhere a smaller vehicle carries goods to the main road. We pack furniture, the kitchen and fragile items in proper material and label every carton by room.'],
            ['Shop, Mandi and Transfer Moves', 'Kaithal is a district headquarters and a big grain market town, so along with households we move shop and trade goods and handle government transfers, with an inventory and a GST invoice for claims.'],
            ['Kaithal to Chandigarh, Delhi and Punjab', 'From Kaithal goods go north to Kurukshetra, Ambala and Chandigarh, south to Jind and Delhi NCR, and west into Punjab. Haryana and tricity moves are usually delivered within a day.'],
            ['Kaithal Se Ghar Shift Karna', 'Kaithal se ghar ya dukaan ka saman Chandigarh, Delhi ya kisi aur shehar bhejna ho, to hamari team packing, loading aur unloading sab sambhalti hai. Booking se pehle free written quotation milta hai, aur car ya bike alag se bhi bheji ja sakti hai.'],
        ],
        'faqs' => [
            ['Do you cover Pundri, Cheeka and Kalayat?', 'Yes. We pick up from every town in Kaithal district and the villages around them.'],
            ['How long does a move from Kaithal to Chandigarh take?', 'Kaithal to Chandigarh is usually loaded and delivered the same day or the next.'],
            ['Can I send only a bike or car from Kaithal without moving house?', 'Yes. A bike is packed in foam and corrugated sheets and sent as a parcel, and a car goes on an open or closed carrier. Each shipment gets a Bilty (LR) number, and you get a free written quote with the pickup and drop details.'],
        ],
    ],
    'karnal' => [
        'name' => 'Karnal', 'district' => 'Karnal', 'hindi' => 'करनाल', 'group' => 'gt',
        'about' => 'Karnal is a large city on NH-44 (GT Road) between Panipat and Kurukshetra, long known as part of Haryana\'s basmati rice belt and as a centre for agricultural and dairy research. We provide home and office shifting and car and bike transport from Karnal with full packing and transit insurance.',
        'areas' => ['Model Town', 'Urban Estate', 'Sector 6', 'Sector 7', 'Sector 8', 'Sector 9', 'Sector 12', 'Sector 13', 'Sector 14', 'Sector 32', 'Kunjpura Road', 'Mughal Canal Market'],
        'near' => ['panipat', 'kurukshetra', 'kaithal', 'yamunanagar'],
        'local' => [
            ['Home Shifting in Karnal\'s Sectors and Model Town', 'Karnal is split between the planned HUDA sectors and the older city around the Mughal Canal market, and the address decides how the day is planned. In Sector 6, Sector 8, Sector 12, Sector 13 and Sector 32 the roads are wide enough for a full truck to stand at the gate, so loading is quick. Model Town, Kunjpura Road and the lanes near the old market are tighter, and there we bring a smaller vehicle that shuttles goods out to the main road. Tell us your floor and whether a lift is available when you book, and the crew arrives with the right number of packers, cartons and wrapping material.'],
            ['Car Transport from Karnal', 'Karnal sits directly on NH-44, the Delhi–Panipat–Karnal–Ambala corridor, so car carriers pass through the city regularly and loading here needs no detour. We come to your address in Karnal, photograph the car and note its fuel level and any existing marks before it goes on the carrier, and move it on an open carrier or a closed one if you would rather the car travel covered. Bikes are packed separately with foam and corrugated sheets. The same condition report is checked at delivery, so you are not driving to Delhi or Chandigarh to hand the vehicle over yourself.'],
            ['Karnal to Delhi NCR and Chandigarh Shifting', 'The routes we run most often from Karnal are south along NH-44 to Delhi, Gurugram, Noida and Faridabad, and north to Ambala, Chandigarh, Mohali and Panchkula. Both directions are short enough that a normal household move is usually packed, loaded and delivered the same day, or by the next morning if packing finishes late. Longer runs — Jaipur, Dehradun, Lucknow, Mumbai or Bengaluru — are quoted with an estimated transit window rather than a promise, and you can follow the shipment with your Bilty (LR) number on our tracking page.'],
            ['Transfer, Research and Student Moves in Karnal', 'Karnal has an unusual share of transfer moves for a city its size. The National Dairy Research Institute, the Indian Institute of Wheat and Barley Research and the Central Soil Salinity Research Institute bring scientists and staff in on posting, and Kalpana Chawla Government Medical College adds doctors and students. Those bookings are often part-loads rather than full houses: a bike, a fridge, a study table and a dozen cartons. We charge for the space actually used, label cartons room by room, and give you a GST invoice and transport documents for a transfer or reimbursement claim.'],
            ['Packers and Movers Near Karnal: Gharaunda, Nilokheri, Taraori and Indri', 'Yes, we collect from the towns around Karnal as well as the city itself. Gharaunda, Nilokheri and Taraori sit on or close to NH-44, and Indri lies on the other side of the district, and a pickup from any of them is booked the same way as one in Model Town: a survey or video call, a written quotation and a fixed date. A village address needs one extra detail from you, which is how far the truck can come along the lane, so we know whether a smaller vehicle should shuttle the goods to the main road. Farm families moving into town, and town families moving to Delhi NCR or Chandigarh, are the most common bookings from these places, and a car or bike can travel in the same booking.'],
            ['Karnal Se Ghar Shift Karna', 'Karnal se Delhi, Chandigarh ya kisi bhi shehar ghar ka saman, car ya bike bhejni ho, to hamari team packing se unloading tak sab sambhalti hai. Sector ya Model Town, kahin se bhi pickup ho, society ya gali ke hisaab se vehicle bheja jata hai aur booking se pehle free written quotation milta hai.'],
        ],
        'faqs' => [
            ['How long does a Karnal to Delhi or Gurugram shift take?', 'Karnal to Delhi is a straight run of roughly 125 km on NH-44, so a normal household move is usually packed, loaded and delivered the same day, and by the next morning at the latest. Gurugram and Noida can take a little longer because of traffic at the drop end. We confirm the date when you book, and the vehicle can be tracked with your Bilty (LR) number.'],
            ['Do you shift goods within Karnal, for example from Sector 13 to Model Town?', 'Yes. Local shifting inside Karnal is one of our regular jobs, whether it is one room from a PG, a 2 BHK in Sector 12 or Sector 13, or a shop near the Mughal Canal market. A local move is normally finished in a single day, and we bring the cartons and packing material with us.'],
            ['How do I choose the best packers and movers in Karnal?', 'Ask for a written quotation that lists packing material, labour, transport, unloading and insurance as separate lines, check that the company has a GST number and an address you can verify, and confirm how you will track your goods. Compare two quotations line by line rather than comparing one figure — the cheaper-looking one often simply has fewer lines in it.'],
            ['Is there a fixed price list for packers and movers in Karnal?', 'No honest company has one, because the cost depends on how much you are moving, the floor and lift at both ends, how much packing is needed and the distance. We give a free written quotation after a survey or video call, with packing, labour, transport and insurance on separate lines, so you know the price before you book.'],
            ['Can I send only a car or a bike from Karnal?', 'Yes. A car travels on a carrier from your Karnal address and a bike goes as a packed parcel, each with a Bilty (LR) number to track it. Share the model, the pickup address and the drop city and we send a free written quotation.'],
        ],
    ],
    'panipat' => [
        'name' => 'Panipat', 'district' => 'Panipat', 'hindi' => 'पानीपत', 'group' => 'gt',
        'about' => 'Panipat is a historic industrial city on NH-44 about 90 km north of Delhi, known as the textile and handloom city and home to a large refinery and petrochemical complex on its outskirts. We handle house shifting, office and factory goods moving and vehicle transport from Panipat.',
        'areas' => ['Model Town', 'Sector 11', 'Sector 12', 'Sector 13-17', 'Sector 18', 'Sector 25', 'Sector 29', 'Tehsil Camp', 'Babail Road', 'Assandh Road', 'Sanauli Road', 'GT Road'],
        'near' => ['sonipat', 'karnal', 'safidon'],
        'local' => [
            ['Home Shifting in Panipat\'s Sectors and Colonies', 'Panipat runs along NH-44 with the HUDA sectors on one side and the older city and its markets on the other. In Sector 11, Sector 12, Sector 13-17 and Sector 18 a full truck can usually reach the gate, so a 2 or 3 BHK is loaded in a few hours. Model Town, Tehsil Camp, Babail Road and the lanes off Assandh Road and Sanauli Road are tighter, and there we bring a smaller vehicle to shuttle goods to the main road. Fragile items are wrapped in bubble wrap and foam, furniture edges get corrugated sheets, and kitchen cartons are labelled before they leave the house.'],
            ['Car Transport from Panipat', 'Panipat sits on NH-44 roughly 90 km from Delhi, which makes it one of the easier Haryana cities for a car carrier to serve: carriers running between Delhi and Chandigarh or Punjab pass the city constantly. We pick the car up from your sector or colony, record its condition in photographs before loading, and send it on an open or a closed carrier. Bikes travel packed in foam and corrugated sheets, on their own or along with your household goods in the same booking, and transit insurance covers the vehicle while it is on the road.'],
            ['Shop, Factory and Handloom Goods Shifting in Panipat', 'Panipat is a textile and handloom city, so a good share of our work here is commercial rather than household: looms, stitching and packing machines, yarn and finished stock from units in the Sector 25 and Sector 29 industrial belt, plus shop fittings from the city markets. We crate or wrap machinery, pack stock so it stays dry and in order, and plan the move for a weekend or a night window so production and billing are not interrupted. You get an invoice and the transport documents your accounts team needs.'],
            ['Panipat to Delhi NCR, Chandigarh and Beyond', 'From Panipat the busiest routes are south to Delhi, Gurugram, Noida and Faridabad and north to Ambala, Chandigarh and Mohali, all on NH-44, with Jaipur, Dehradun and Lucknow next after those. Short NCR moves are normally delivered the same day, while Mumbai, Bengaluru and Hyderabad take several days by road and are quoted with a transit window. For a big move a supervisor can survey the house first instead of quoting blind over the phone. Panipat mein ghar ya factory ka saman shift karna ho, likha hua quotation pehle milta hai.'],
            ['Bike Transport Service from Panipat', 'A bike can be sent from Panipat as a road parcel, on its own or with your household goods. We pick it up from your house, shop or hostel, wrap the tank, headlight and mirrors, pack it in foam and corrugated sheets, and photograph it with its fuel level and any existing marks before it leaves. Students and people on transfer use this most, because it saves riding a bike down NH-44 into Delhi traffic or up to Chandigarh. The cost depends on the distance, the size of the bike and whether it travels alone or with a load, and you get it in a written quotation before booking. Transit insurance covers the bike while it is on the road, and you keep the condition report to compare at delivery.'],
        ],
        'faqs' => [
            ['How long does a Panipat to Delhi or Gurugram shift take?', 'Panipat is about 90 km from Delhi on NH-44, so a household move is usually packed, loaded and delivered on the same day. If packing finishes late in the evening we deliver the next morning rather than unloading at night. Gurugram and Noida can add a couple of hours because of traffic at the drop end.'],
            ['Can you move handloom stock, looms or factory machinery from Panipat?', 'Yes. Along with household shifting we move looms, stitching and packing machines, yarn and finished stock from the industrial sectors, and shop fittings from the city markets. Machinery is crated or wrapped and loaded with proper equipment, and we can work over a weekend or at night so your unit does not lose a working day.'],
            ['Do you also pick up from Samalkha, Israna and the villages around Panipat?', 'Yes. We cover Panipat district, including Samalkha and Israna on the NH-44 side and the villages towards Madlauda and Bapoli. Pickup from a village address is arranged the same way as from the city — tell us the exact location when you book so we send a vehicle that can reach the lane.'],
            ['What does house shifting cost in Panipat, and is there a price list?', 'There is no fixed price list, because a move is priced by volume, floor, lift access, packing and distance. After a free survey or video call we give a written quotation with each item on its own line, and a local move inside Panipat is normally quoted for a single day of work.'],
        ],
    ],
    'sonipat' => [
        'name' => 'Sonipat', 'district' => 'Sonipat', 'hindi' => 'सोनीपत', 'group' => 'gt',
        'about' => 'Sonipat is on NH-44 right next to Delhi, with a fast-growing education and industrial belt. We move homes, offices and vehicles from Sonipat to anywhere in India.',
        'near' => ['panipat', 'rohtak', 'bahadurgarh'],
        'desc' => 'Packers and movers in Sonipat: home shifting in the sectors, Kundli and Rai, student moves from the university belt, plus car and bike transport across India.',
        'local' => [
            ['Home Shifting in Sonipat\'s Sectors and New Townships', 'Sonipat has grown fast, with HUDA sectors and new townships along NH-44 and the road to Kundli alongside the older city. Society moves need a gate pass and lift booking; older areas have narrower lanes where a smaller vehicle helps. We pack furniture and fragile items properly and label cartons by room.'],
            ['Student and Faculty Moves from the University Belt', 'The Rai Education City and the universities around Sonipat bring students and faculty from all over India. End-of-session moves are often small: a bike and a few cartons from a hostel or PG, booked as a part-load so you pay only for the space used.'],
            ['Kundli, Rai and Industrial Moves', 'The industrial areas at Kundli and Rai have many units and warehouses. We move machinery, racks and stock, wrapped or crated and loaded with the right equipment, and plan around your working hours.'],
            ['Sonipat Se Ghar Shift Karna', 'Sonipat se Delhi, Gurugram, Chandigarh ya kisi bhi shehar ghar ka saman, car ya bike bhejna ho to hamari team survey se le kar unloading tak sab sambhalti hai. Sector ya township ke gate pass aur lift ka time pehle confirm kar liya jata hai, aur free written quotation booking se pehle milta hai.'],
            ['Sonipat to Delhi, Panipat and the Rest of India', 'Sonipat is right next to Delhi on NH-44, so Delhi NCR moves are usually done the same day, Panipat and Karnal too. Long routes are quoted with a transit window, and cars go on open or closed carriers.'],
        ],
        'faqs' => [
            ['Can you send a bike or car from Sonipat to another city?', 'Yes. A bike is packed in foam and corrugated sheets and sent by road, and a car goes on a carrier with pickup from your Sonipat society or house. Both can be covered by transit insurance on request.'],
            ['Can you shift a hostel room or PG near the Sonipat universities?', 'Yes. Small moves like a bike and some cartons are booked as a part-load to any city in India.'],
            ['How long does a move from Sonipat to Delhi take?', 'Sonipat to Delhi is a short run and is usually loaded and delivered the same day.'],
            ['Do you move factory goods from Kundli or Rai?', 'Yes. We wrap or crate machinery and stock and move it with suitable equipment and crew.'],
        ],
    ],
    'kurukshetra' => [
        'name' => 'Kurukshetra', 'district' => 'Kurukshetra', 'hindi' => 'कुरुक्षेत्र', 'group' => 'gt',
        'about' => 'Kurukshetra (Thanesar) is a university and pilgrimage city near NH-44 between Karnal and Ambala. We provide packing and moving and car and bike transport from Kurukshetra.',
        'near' => ['karnal', 'ambala', 'kaithal', 'yamunanagar'],
        'desc' => 'Packers and movers in Kurukshetra: home shifting in Thanesar, student moves from Kurukshetra University and NIT, plus car and bike transport across India.',
        'local' => [
            ['Home Shifting in Kurukshetra and Thanesar', 'Kurukshetra and Thanesar have planned sectors, university campuses and an older town around the sarovars. We load directly where a truck can reach the gate and use a smaller vehicle in tighter lanes, with furniture wrapped and cartons labelled by room.'],
            ['Student and Faculty Moves from Kurukshetra University and NIT', 'Kurukshetra University and NIT Kurukshetra bring students and faculty in and out every session. Many moves are small, a bike and some cartons from a hostel, and are booked as part-loads so you pay for the space used.'],
            ['Kurukshetra to Chandigarh, Delhi and Beyond', 'Kurukshetra is close to NH-44 at Pipli, so goods leave easily for Ambala and Chandigarh in one direction and Karnal, Panipat and Delhi NCR in the other. We also cover Shahabad, Ladwa and Pehowa.'],
        ],
        'faqs' => [
            ['Can you move my hostel goods from Kurukshetra University or NIT?', 'Yes. A bike and a few cartons are booked as a part-load to any city in India.'],
            ['Do you cover Pipli, Shahabad, Ladwa and Pehowa?', 'Yes. We pick up from all of these and the villages around Kurukshetra.'],
        ],
    ],
    'ambala' => [
        'name' => 'Ambala', 'district' => 'Ambala', 'hindi' => 'अंबाला', 'group' => 'gt',
        'about' => 'Ambala, with its large cantonment, is a gateway to Chandigarh, Punjab and Himachal, and one of North India\'s busiest railway junctions. We handle defence and government transfer moves, home shifting and vehicle transport from Ambala City and Ambala Cantt.',
        'title' => 'Packers and Movers in Ambala Cantt & Ambala City — Shifting',
        'desc' => 'Packers and movers in Ambala City and Ambala Cantt: defence and government transfer moves, home shifting, car and bike transport, with transit insurance.',
        'areas' => ['Ambala Cantt', 'Ambala City', 'Mahesh Nagar', 'Sadar Bazar', 'Model Town', 'Baldev Nagar', 'Prem Nagar', 'Jandli', 'Sector 7', 'Sector 8', 'Sector 9', 'Manav Chowk'],
        'near' => ['kurukshetra', 'yamunanagar', 'karnal'],
        'local' => [
            ['Home Shifting in Ambala City and Ambala Cantt', 'Ambala is really two towns about eight kilometres apart, and a move is planned differently in each. Ambala Cantt has broad roads, bungalows and quarters where a truck can stand close to the gate, though entry to some areas needs permission arranged in advance. Ambala City — Model Town, Prem Nagar, Baldev Nagar, Jandli and the HUDA sectors — is a mix of kothis, builder floors and older colonies with narrower lanes, where a smaller vehicle shuttles goods to the main road. Tell us which side of Ambala you are on, and your floor, when you book.'],
            ['Defence and Government Transfer Moves from Ambala Cantt', 'Ambala Cantt is one of the country\'s oldest cantonments and has an Air Force station, so postings and transfers are a steady part of our work here. A transfer move usually comes with a short notice period and a claim to file afterwards, so we pack with proper material, make an inventory, label cartons room by room, and give you a GST invoice along with the transport documents your office needs for reimbursement. Goods can also be held in storage for a period if your new quarter has not been allotted yet.'],
            ['Car Transport from Ambala', 'Ambala sits on NH-44 where the Delhi and Chandigarh traffic meets the Kaithal and Hisar road, so carriers are easy to arrange in both directions. We collect the car from your address in Ambala City or Ambala Cantt, photograph its condition and fuel level before loading, and move it on an open or a closed carrier. Bikes are wrapped in foam, bubble wrap and corrugated sheets and sent as a road parcel, alone or with your household goods. Doorstep pickup means you do not have to drive to Chandigarh or Delhi to hand the vehicle over.'],
            ['Ambala to Chandigarh, Delhi and the Hills', 'Ambala is the gateway between the plains and the hills, and that shows in the routes we run from it: Chandigarh, Mohali and Panchkula are about an hour away, Delhi NCR is a few hours down NH-44, and we regularly move families on to Shimla, Solan, Kasauli, Dehradun and Jammu. Tricity and NCR moves are normally delivered the same day or the next morning. Hill destinations depend on the road and the size of vehicle that can reach the new address, which we confirm before quoting rather than after loading.'],
            ['Bike Transport from Ambala Cantt and Ambala City', 'Yes, we send bikes and scooters from Ambala by road, alone or with a household move. This is a regular booking from Ambala Cantt, where postings and transfers mean a rider often has to be at a new station before the bike can follow. We collect it from your quarter, colony or hostel, pack it in foam and corrugated sheets, record the fuel level and any marks, and deliver it to your new address. Chandigarh, Mohali and Panchkula are a short run, Delhi NCR is usually same day or next morning, and farther cities are quoted with a transit window. The price depends on distance and bike size and is written down before you book.'],
        ],
        'faqs' => [
            ['Do you cover both Ambala City and Ambala Cantt?', 'Yes, both, along with the colonies and villages around them. In Ambala Cantt we pick up from Mahesh Nagar, the Sadar Bazar side and the quarters near the railway junction; in Ambala City from Model Town, Prem Nagar, Baldev Nagar, Jandli and the HUDA sectors. Barara, Naraingarh and the nearby towns in Ambala district are covered too.'],
            ['What decides the price of packers and movers in Ambala Cantt?', 'There is no fixed rate card. For a local shift inside Ambala the main factors are the size of the house, the floor and how close the vehicle can park. For an outstation or transfer move it is the distance, the volume of goods, and whether a car or bike is travelling as well. We give a written quotation before you book, broken into packing, labour, transport and insurance, so nothing is added later. Call ' . SITE_PHONE_DISPLAY . ' with your pickup area and drop city.'],
            ['How long does shifting from Ambala to Chandigarh or Delhi take?', 'Ambala to Chandigarh, Mohali or Panchkula is a short run and is normally loaded and delivered the same day. Ambala to Delhi NCR is usually a same-day or next-morning delivery on NH-44. Hill routes such as Shimla, Solan or Dehradun take a day or two depending on the road and the vehicle size the new address allows.'],
            ['Can I send my bike from Ambala without taking it to a railway station?', 'Yes. Our bike service is by road with doorstep pickup, so you do not have to take the bike to a railway parcel office or do the paperwork yourself. Keep the RC and insurance papers ready for pickup, and we handle the packing, loading and delivery.'],
        ],
    ],
    'yamunanagar' => [
        'name' => 'Yamunanagar', 'district' => 'Yamunanagar', 'hindi' => 'यमुनानगर', 'group' => 'gt',
        'about' => 'Yamunanagar (also written Yamuna Nagar), with its twin town Jagadhri, is an industrial city known for plywood and metal goods. We move homes, offices and vehicles from Yamunanagar to every major city in India.',
        'near' => ['ambala', 'kurukshetra', 'karnal'],
        'desc' => 'Packers and movers in Yamunanagar and Jagadhri: home shifting, plywood and metal industry goods, plus car and bike transport from Yamunanagar across India.',
        'local' => [
            ['Home Shifting in Yamunanagar and Jagadhri', 'Yamunanagar and its twin town Jagadhri have newer colonies and an older town with narrow bazaar lanes. We load directly where a truck can reach and shuttle goods with a smaller vehicle elsewhere, packing furniture and fragile items properly.'],
            ['Plywood, Metal and Industrial Goods', 'Yamunanagar is known for plywood and Jagadhri for metal goods, so we move a good share of commercial loads: machinery, stock and finished goods from units and godowns, wrapped or crated and documented for your accounts.'],
            ['Routes from Yamunanagar', 'From Yamunanagar goods go to Ambala and Chandigarh, to Saharanpur and Dehradun across the border, down NH-44 to Delhi NCR, and anywhere in India. Cars and bikes can travel with your household goods.'],
        ],
        'faqs' => [
            ['Do you move plywood or factory stock from Yamunanagar?', 'Yes. We pack and list stock, wrap or crate machinery, and load it with the right equipment.'],
            ['Do you cover Jagadhri, Radaur and Chhachhrauli?', 'Yes. We pick up from all of these towns and the villages around them.'],
        ],
    ],
    'jhajjar' => [
        'name' => 'Jhajjar', 'district' => 'Jhajjar', 'hindi' => 'झज्जर', 'group' => 'south',
        'about' => 'Jhajjar is a district headquarters between Rohtak, Rewari and Delhi. We provide house shifting and car and bike transport from Jhajjar with doorstep pickup.',
        'near' => ['bahadurgarh', 'rohtak', 'charkhi-dadri', 'rewari', 'faridabad'],
        'local' => [
            ['Home Shifting in Jhajjar', 'Jhajjar is a district headquarters between Rohtak, Rewari and Delhi. We move family homes from the town and the villages around it, using a smaller vehicle where lanes are tight, and also cover Beri, Badli and Badsa.'],
            ['Jhajjar Se Ghar Shift Karna', 'Jhajjar se Delhi, Rohtak, Rewari ya kisi aur shehar ghar shift karna ho, to hamari team doorstep se packing karke saman pahunchati hai. Car aur bike bhi bhej sakte hain, aur booking se pehle likhit quotation milta hai.'],
            ['Hospital Staff and Transfer Moves', 'The national cancer institute campus at Badsa and the district offices bring doctors, staff and government employees to Jhajjar on postings. We plan packing around joining dates, make an inventory and give a GST invoice for claims.'],
        ],
        'faqs' => [
            ['Do you cover Beri, Badli and Badsa?', 'Yes. We pick up from every town in Jhajjar district and the villages around them.'],
            ['How long does a move from Jhajjar to Delhi take?', 'Jhajjar to Delhi NCR is a short run and is usually delivered the same day.'],
            ['Can you move a car or bike from Jhajjar to another city?', 'Yes. A car goes on a carrier from your Jhajjar address and a bike is packed and sent as a parcel, either with your household goods or on its own, and transit insurance is available on request.'],
        ],
    ],
    'bahadurgarh' => [
        'name' => 'Bahadurgarh', 'district' => 'Jhajjar', 'hindi' => 'बहादुरगढ़', 'group' => 'south',
        'about' => 'Bahadurgarh sits on the Delhi border on NH-9 and has a large industrial area. We handle home and office shifting and vehicle transport from Bahadurgarh to every part of India.',
        'near' => ['jhajjar', 'rohtak', 'sonipat'],
        'desc' => 'Packers and movers in Bahadurgarh: home shifting next to Delhi, industrial and footwear unit moves, plus car and bike transport from Bahadurgarh across India.',
        'local' => [
            ['Home Shifting in Bahadurgarh', 'Bahadurgarh sits on the Delhi border on NH-9 and has grown into a large residential town with sectors and new societies. Society moves need a gate pass and lift booking, while older areas may need a smaller vehicle. We pack properly and label cartons by room.'],
            ['Industrial and Warehouse Moves', 'Bahadurgarh\'s industrial areas have many factories, including a large footwear cluster, and warehouses. We move machinery, racks and stock, wrapped or crated and loaded with suitable equipment, and plan around your working hours.'],
            ['Bahadurgarh to Delhi and the Rest of India', 'With the Metro running in from Delhi and NH-9 at its doorstep, Bahadurgarh to Delhi or Gurugram is usually a same-day move. Rohtak and Hisar are easy runs west, and cars go on open or closed carriers to any city.'],
            ['Bahadurgarh Se Ghar Shift Karna', 'Bahadurgarh se Delhi, Gurugram ya kisi aur shehar mein ghar ya office shift karna ho, to hamari team packing se unloading tak sab sambhalti hai. Society ke gate pass aur lift ka time pehle confirm kiya jata hai, aur booking se pehle free written quotation milta hai.'],
        ],
        'faqs' => [
            ['How long does a move from Bahadurgarh to Delhi take?', 'Bahadurgarh to Delhi is a short run and is usually done the same day.'],
            ['Do you move factory goods from Bahadurgarh?', 'Yes. We wrap or crate machinery and stock and move it with the right equipment and crew.'],
            ['Can you move a PG or single-room set-up from Bahadurgarh to Delhi?', 'Yes. A small move with a bed, a few cartons and a bike is booked as a part load, so you pay only for the space and labour used. Send the item list for a free written quote.'],
        ],
    ],
    'rewari' => [
        'name' => 'Rewari', 'district' => 'Rewari', 'hindi' => 'रेवाड़ी', 'group' => 'south',
        'about' => 'Rewari is a district headquarters and railway junction in south Haryana, close to Gurugram and the Rajasthan border. We move homes, offices and vehicles from Rewari across India.',
        'near' => ['narnaul', 'jhajjar', 'charkhi-dadri', 'gurugram', 'manesar'],
        'desc' => 'Packers and movers in Rewari: home shifting, Bawal and Dharuhera industrial moves, defence family transfers, plus car and bike transport across India.',
        'local' => [
            ['Home Shifting in Rewari', 'Rewari has sectors and colonies alongside an old town with narrow bazaar lanes. We load directly where a truck can reach the gate and use a smaller vehicle elsewhere, packing furniture and fragile items properly and labelling cartons by room.'],
            ['Bawal and Dharuhera Industrial Moves', 'The industrial belts at Bawal and Dharuhera have many factories and warehouses. We move machinery, racks and stock, wrapped or crated and loaded with suitable equipment, with the documents your accounts need.'],
            ['Rewari Se Ghar Shift Karna', 'Rewari se Gurugram, Delhi, Jaipur ya kisi aur shehar ghar ka saman, car ya bike bhejni ho, to hamari team survey, packing, loading aur unloading sab sambhalti hai. Booking se pehle free written quotation milta hai, aur saman ke saath transit insurance bhi liya ja sakta hai.'],
            ['Defence Families and Routes from Rewari', 'Rewari and the Ahirwal belt have many defence families, so transfer moves are common, with an inventory and a GST invoice for claims. Gurugram and Delhi NCR are short runs, and Rajasthan is close by to the south-west.'],
        ],
        'faqs' => [
            ['Do you shift from Rewari to Jaipur or other Rajasthan cities?', 'Yes. Rewari is on the Delhi–Jaipur highway (NH-48), so Rajasthan is a short run for us. Most household moves are delivered within a day, depending on loading time and the rules at the new building.'],
            ['Do you cover Bawal, Dharuhera and Kosli?', 'Yes. We pick up from all of these and the villages around Rewari.'],
            ['How long does a move from Rewari to Gurugram take?', 'Rewari to Gurugram is a short run and is usually delivered the same day.'],
        ],
    ],
    'narnaul' => [
        'name' => 'Narnaul', 'district' => 'Mahendragarh', 'hindi' => 'नारनौल', 'group' => 'south',
        'about' => 'Narnaul is the headquarters of Mahendragarh district near the Rajasthan border. We provide doorstep packing, home shifting and car and bike transport from Narnaul.',
        'near' => ['rewari', 'loharu', 'charkhi-dadri', 'mahendragarh'],
        'local' => [
            ['Home Shifting in Narnaul', 'Narnaul is the headquarters of Mahendragarh district near the Rajasthan border. We move family homes from the town and the villages around it, packing furniture and trunks properly and using a smaller vehicle where lanes are tight.'],
            ['Transfer Moves and Routes from Narnaul', 'As a district headquarters Narnaul has regular government and defence transfers, handled with an inventory and a GST invoice. Goods go to Rewari, Gurugram and Delhi NCR, into Rajasthan, and anywhere in India.'],
            ['Narnaul Se Ghar Shift Karna', 'Narnaul se Rewari, Gurugram, Delhi ya Rajasthan mein ghar shift karna ho, to hamari team packing, loading aur unloading sab sambhalti hai. Booking se pehle free written quotation milta hai, aur car ya bike alag se bhi bheji ja sakti hai.'],
        ],
        'faqs' => [
            ['Do you deliver from Narnaul to Rajasthan?', 'Yes. We deliver to every city in Rajasthan and the rest of India.'],
            ['Do you handle transfer moves from Narnaul?', 'Yes. We provide an inventory, a GST invoice and storage if needed.'],
            ['Can I send a bike or car from Narnaul without shifting the whole house?', 'Yes. A bike is packed in foam and corrugated sheets and sent as a parcel, and a car goes on an open or closed carrier. Every shipment has a Bilty (LR) number, and the quote is free and in writing.'],
        ],
    ],
    'mahendragarh' => [
        'name' => 'Mahendragarh', 'district' => 'Mahendragarh', 'hindi' => 'महेंद्रगढ़', 'group' => 'south',
        'about' => 'Mahendragarh is a town in south Haryana close to the Rajasthan border, near the Central University of Haryana. We move homes, student and staff households, cars and bikes from Mahendragarh to anywhere in India.',
        'near' => ['narnaul', 'rewari', 'charkhi-dadri'],
        'local' => [
            ['Home Shifting in Mahendragarh', 'We move family homes from Mahendragarh town and the villages around it, packing furniture and trunks properly, checking the approach road for village addresses, and labelling every carton.'],
            ['University Staff and Student Moves', 'The Central University of Haryana near Mahendragarh brings students and faculty from across India. Many moves are small, a bike and some cartons, and are booked as part-loads so you pay only for the space used.'],
        ],
        'faqs' => [
            ['Can you move my goods from the Central University of Haryana?', 'Yes. A bike and a few cartons are booked as a part-load to any city in India.'],
            ['Do you deliver from Mahendragarh to Rajasthan?', 'Yes. We deliver to every city in Rajasthan and the rest of India.'],
        ],
    ],
    'gurugram' => [
        'name' => 'Gurugram', 'district' => 'Gurugram', 'hindi' => 'गुरुग्राम', 'group' => 'south',
        'about' => 'Gurugram is one of our operational hubs and the corporate centre of NCR. We handle flat and villa shifting, corporate office relocation and car and bike transport from Gurugram to anywhere in India.',
        'title' => 'Packers and Movers in Gurgaon (Gurugram) — DLF, Sohna Road',
        'desc' => 'Packers and movers in Gurgaon (Gurugram): DLF Phases 1-5, Sushant Lok, Palam Vihar, Sohna Road and every sector. Flat shifting, car and bike transport.',
        'areas' => ['DLF Phase 1', 'DLF Phase 2', 'DLF Phase 3', 'DLF Phase 4', 'DLF Phase 5', 'Sushant Lok', 'Palam Vihar', 'South City 1 & 2', 'Sector 14', 'Sector 15', 'Sector 43', 'Sector 47', 'Sector 49', 'Sector 23', 'Sector 24', 'Sector 37', 'Sector 53', 'Sector 55', 'Sector 56', 'Sector 57', 'Sector 72', 'Sector 83', 'Sector 85', 'Sector 104', 'Badshahpur', 'Ashok Vihar', 'Laxman Vihar', 'Bhim Nagar', 'Maruti Kunj', 'Sadar Bazar', 'Golf Course Road', 'Sohna Road', 'Cyber City', 'Udyog Vihar', 'New Gurugram', 'IMT Manesar'],
        'near' => ['faridabad', 'sohna', 'rewari', 'jhajjar', 'bahadurgarh', 'manesar'],
        'local' => [
            ['Flat and Villa Shifting in DLF, Sushant Lok and Sohna Road', 'The DLF phases and Sushant Lok are a mix of independent kothis, builder floors and condominiums, and each needs a different approach. In DLF Phase 1, DLF Phase 2 and the block-wise lanes of DLF Phase 3, including U Block, the vehicle often has to wait on the service lane while goods come out through a narrow gate. In DLF Phase 5, on Golf Course Road and in the Sohna Road towers it is a high-rise job instead: a lift slot, floor and lift protection, and furniture dismantled before it reaches the service lift.'],
            ['Home Shifting Across Gurgaon Sectors, Old and New', 'Old Gurgaon — Sector 14, Sector 15 and Palam Vihar — is mostly independent houses and builder floors with lanes that suit a smaller vehicle. The middle sectors such as 43, 47, 49, 56 and 57 are a mix of HUDA plots and societies off Golf Course Extension and Sohna Road. New Gurugram, from Sector 83 onwards along the Dwarka Expressway and NH-48, is almost entirely high-rise condominiums where gate passes and lift timings decide how the day runs. Tell us your sector and floor and we size the crew and vehicle to match.'],
            ['Car Transport from Gurugram', 'Gurugram sits on NH-48, the Delhi–Jaipur highway, with the KMP Expressway on its outer side, so carriers load here for Jaipur, Mumbai, Pune, Bengaluru, Hyderabad, Chandigarh and the Punjab and Haryana cities every week. We pick the car up from your society or kothi, record its condition in photographs before loading, and move it on an open or closed carrier. Bikes are packed with foam and corrugated sheets and can travel on their own or with your household goods in the same booking.'],
            ['Bike Transport from Gurgaon to Pune, Mumbai, Jaipur and Goa', 'A bike can be sent from Gurgaon on its own, without any household goods going with it. We collect the bike or scooter from your society or kothi, photograph it from every side, wrap the tank, panels and mudguards in foam, bubble wrap and corrugated sheets, bring the fuel down to a safe level, and send it by road as a packed parcel. The destinations asked for most from here are Jaipur, Pune, Mumbai, Goa and Bengaluru: Jaipur is normally a day or two, while Pune, Mumbai and Goa take several days by road. Each bike travels against a Bilty (LR) number you can follow on our tracking page, and two bikes in one booking cost less than two separate ones.'],
            ['Office Relocation in Cyber City, Udyog Vihar and Manesar', 'Corporate moves in Gurugram usually have to happen outside working hours. We survey the office first, label workstations and cartons by seat or department, pack IT equipment separately, and move over a weekend or a night window so your team logs in from the new address on Monday. The same approach works for warehouses and units in Udyog Vihar and IMT Manesar, where we move racking, stock and machinery with proper documentation.'],
            ['Gurgaon Se Ghar Shift Karna', 'Gurgaon se Delhi, Jaipur, Mumbai ya kisi bhi shehar ghar shift karna ho, ya sirf car ya bike bhejni ho, hamari team survey se le kar unloading tak sab sambhalti hai. Society ka gate pass aur lift ka time pehle confirm kiya jata hai, aur booking se pehle free written quotation milta hai.'],
        ],
        'faqs' => [
            ['Which parts of Gurgaon do you reach, and how quickly?', 'We work across Gurugram daily — Old Gurgaon sectors 14 and 15, Palam Vihar, DLF Phases 1 to 5, Sushant Lok, South City, Golf Course Road, Sohna Road, the New Gurugram sectors from 83 onwards, and IMT Manesar. For most addresses a supervisor can do a survey the same day or the next, which is usually what people want when they search for packers and movers near me in Gurgaon.'],
            ['Should I just take the cheapest packers and movers in Gurgaon?', 'A very low number often leaves out packing material, labour, lift or society charges, or insurance, and the difference turns up on moving day. Compare written quotations line by line rather than comparing one figure. Ours lists packing, loading, transport, unloading and insurance before you book, so you know what is included.'],
            ['Do you handle society gate passes and lift booking in DLF Phase 3 and high-rise condominiums?', 'Yes. Many Gurugram societies, from the lanes of DLF Phase 3 to the towers on Golf Course Road and Sohna Road, need a gate pass, a booked service lift and sometimes a fixed time window. Share your society rules when you book and we plan the move around them, bringing lift and floor protection where the RWA asks for it.'],
            ['Do you do local shifting in Gurgaon, for example Sector 53 to Sohna Road?', 'Yes. Local shifting within Gurgaon, between sectors, DLF phases, Golf Course Road and Sohna Road, is one of our most common jobs and is usually finished in one day, planned around each society\'s gate pass and lift slot.'],
            ['Can I move from a PG or a single room in Gurgaon with just a few boxes?', 'Yes. Many people in Gurgaon work in Cyber City or Udyog Vihar and live in a PG or a one-room set, so a bike, a mattress and a few cartons is a common load. It goes as a part load and the written quotation shows the charge for that load only.'],
        ],
    ],
    'faridabad' => [
        'name' => 'Faridabad', 'district' => 'Faridabad', 'hindi' => 'फरीदाबाद', 'group' => 'south',
        'title' => 'Packers and Movers in Faridabad — Home Shifting & Car Transport',
        'desc' => 'Packers and movers in Faridabad: NIT, Old Faridabad, Sector 15, Sector 37, Greater Faridabad and Ballabgarh. Home shifting, car and bike transport, insured.',
        'about' => 'Faridabad is Haryana\'s largest city and a core part of Delhi NCR, stretched along NH-19 from Sarai Khawaja and Old Faridabad through NIT down to Ballabgarh, with the Delhi Metro Violet Line running most of that length. It is an old manufacturing city — auto components, engineering goods, tyres and garments — alongside new high-rise sectors in Greater Faridabad. We handle flat and house shifting, office, shop and factory moves, and car and bike transport from every sector of Faridabad.',
        'areas' => ['NIT Faridabad', 'Old Faridabad', 'Sector 15', 'Sector 15A', 'Sector 16', 'Sector 21', 'Sector 37', 'Sector 46', 'Sector 88', 'Greater Faridabad (Neharpar)', 'Ballabgarh (Ballabhgarh)', 'Greenfield Colony', 'Surajkund', 'Sarai Khawaja'],
        'near' => ['gurugram', 'sohna', 'jhajjar', 'bahadurgarh', 'sonipat', 'palwal'],
        'local' => [
            ['Home Shifting in Faridabad\'s Sectors and NIT Colonies', 'Faridabad covers a lot of ground, and the type of address changes the plan more than the distance does. The NIT numbered blocks and Old Faridabad have older, tighter streets where a smaller vehicle shuttles goods to the main road. Sector 15, Sector 15A, Sector 16, Sector 21 and Sector 37 are planned HUDA sectors with kothis and builder floors where a full truck can usually reach the gate. In Greater Faridabad, or Neharpar, it is mostly high-rise societies, so a lift slot and a gate pass decide the timing of the day.'],
            ['Car Transport from Faridabad', 'Faridabad sits on NH-19, the Delhi–Mathura–Agra corridor, so carriers heading south and east pass through regularly and loading here is straightforward. We collect the car from your sector or society, photograph its condition and fuel level before it goes on the carrier, and move it on an open or closed carrier as you choose. Bikes are wrapped in foam, bubble wrap and corrugated sheets and sent as a road parcel, on their own or with your household goods in the same booking.'],
            ['Office, Shop and Factory Shifting in Faridabad', 'Faridabad\'s industrial sectors mean a steady flow of unit shifts, not just household moves. We handle office furniture and IT equipment, shop stock and fittings, and factory racking, tools and machinery, with labelled packing so the new premises can be set up in the right order. Unit moves are usually planned for a weekend or a night window so production and billing are not interrupted, and we provide the invoice and transport documents your accounts team needs.'],
            ['Faridabad to Delhi, Noida and Gurugram Shifting', 'Short NCR moves are our most common Faridabad bookings: into South Delhi and East Delhi, across the Yamuna to Noida, or over to Gurugram. These are usually packed, loaded and delivered the same day, or by the next morning when packing runs late. Longer routes from Faridabad — Jaipur, Lucknow, Chandigarh, Mumbai, Bengaluru — are quoted with an estimated transit window, and you can follow the shipment with your Bilty (LR) number on our tracking page.'],
        ],
        'faqs' => [
            ['Do you cover NIT, Greater Faridabad and Ballabgarh as well as the main sectors?', 'Yes. We pick up from all of Faridabad: the NIT blocks, Old Faridabad, Sector 15, Sector 21, Sector 37, Sector 46, Surajkund, Greater Faridabad (Neharpar) and Ballabgarh, along with Sarai Khawaja and the industrial sectors.'],
            ['How long does a local shift inside Faridabad take, say Sector 15 to Sector 37?', 'A local move inside Faridabad is normally finished in a single day. A 1 or 2 BHK is usually packed in the morning and unloaded the same afternoon; a larger house with a lot of furniture can take a full day plus part of the next. High-rise addresses in Greater Faridabad depend on the lift slot the society gives us.'],
            ['Can you move a single bike or a few items from Faridabad?', 'Yes. You can send just a bike, a fridge, a washing machine or a few cartons — you are charged for the space used rather than a full truck. Bikes are packed properly before loading and are insured in transit like any other shipment.'],
        ],
    ],
    'manesar' => [
        'name' => 'Manesar', 'district' => 'Gurugram', 'hindi' => 'मानेसर', 'group' => 'south',
        'about' => 'Manesar, on NH-48 just south of Gurugram, is home to IMT Manesar, one of Haryana\'s biggest industrial townships, with automobile plants, suppliers and warehouses. We move homes, offices, factory goods, cars and bikes from Manesar to anywhere in India.',
        'near' => ['gurugram', 'sohna', 'rewari', 'jhajjar', 'faridabad'],
        'desc' => 'Packers and movers in Manesar, Gurgaon: home and flat shifting, IMT Manesar factory and warehouse moves, and car and bike transport across India.',
        'local' => [
            ['Home and Flat Shifting in Manesar', 'Many people working in IMT Manesar live in flats and rented rooms around the township and in the new sectors towards Gurugram. Society moves need a gate pass and lift booking, while rented rooms in the villages are small, quick jobs. We pack furniture and fragile items properly and label cartons by room.'],
            ['IMT Manesar Factory and Warehouse Moves', 'IMT Manesar is full of automobile and component plants, suppliers and warehouses. We move machinery, racks, stock and office set-ups, wrapped or crated and loaded with suitable equipment, and plan the move around shifts so production is not held up.'],
            ['Routes from Manesar', 'Manesar sits on NH-48 with the KMP Expressway close by, so Gurugram and Delhi are short runs, Jaipur is straight down the highway, and long routes to Mumbai, Pune and Bengaluru load easily. Cars go on open or closed carriers.'],
        ],
        'faqs' => [
            ['Can you move a factory unit inside IMT Manesar?', 'Yes. We survey the unit, wrap or crate machinery and plan the move around your shifts.'],
            ['How long does a move from Manesar to Gurugram take?', 'Manesar to Gurugram is a short run and is usually done the same day.'],
        ],
    ],
    'palwal' => [
        'name' => 'Palwal', 'district' => 'Palwal', 'hindi' => 'पलवल', 'group' => 'south',
        'about' => 'Palwal is a district headquarters on NH-19, the Delhi–Agra highway, south of Faridabad. We move homes, shops, cars and bikes from Palwal to Delhi NCR, Agra, Mathura and every major city in India.',
        'near' => ['faridabad', 'gurugram', 'sohna'],
        'local' => [
            ['Home Shifting in Palwal', 'Palwal has new sectors and colonies alongside the older town. Where a truck can reach the gate we load directly; in tighter lanes we use a smaller vehicle. Furniture is dismantled and wrapped, fragile items go in cartons, and everything is labelled by room.'],
            ['Palwal to Faridabad, Delhi and Agra', 'Palwal is on the Delhi–Agra highway, so Faridabad and Delhi NCR are short runs north and Mathura and Agra are short runs south. Moves to Delhi NCR are usually same-day jobs, and cars and bikes can travel with your household goods.'],
        ],
        'faqs' => [
            ['How long does a move from Palwal to Delhi take?', 'Palwal to Delhi NCR is a short run and is usually delivered the same day.'],
            ['Do you deliver from Palwal to Mathura or Agra?', 'Yes. We deliver to Mathura, Agra and every other city in India.'],
        ],
    ],
    'sohna' => [
        'name' => 'Sohna', 'district' => 'Gurugram', 'hindi' => 'सोहना', 'group' => 'south',
        'about' => 'Sohna is a fast-changing town in Gurugram district, about 25 km south of Gurugram on the Gurgaon–Alwar road (NH-248A), at the foot of the Aravallis and long known for its sulphur hot springs. The elevated road from Gurugram, the KMP Expressway and the Delhi–Mumbai Expressway have brought it within easy reach of all of NCR, and housing societies and the IMT Sohna industrial township have grown along with them. We handle flat and house shifting, factory, shop and office moves, and car and bike transport from Sohna and the villages around it.',
        'areas' => ['Sohna Town', 'Sohna Road', 'IMT Sohna', 'Bhondsi', 'Ghamroj', 'Damdama', 'Raisina', 'Tikli', 'Alipur', 'Nuh Road'],
        'near' => ['gurugram', 'faridabad', 'rewari', 'palwal'],
        'local' => [
            ['Home and Flat Shifting in Sohna and Along Sohna Road', 'Sohna has two kinds of address now. The old town, with its kothis and market lanes, is tight enough that we bring a smaller vehicle and shuttle goods out to the main road. The new societies along the Sohna elevated road and the sectors between Sohna and Gurugram are high-rise jobs instead: a gate pass, a booked service lift, lift and floor protection, and furniture dismantled before it reaches the lift. Share your society rules and your floor when you book and we size the crew and the vehicle to match.'],
            ['Car Transport from Sohna', 'Sohna is well placed for vehicle transport: the KMP Expressway runs past it, the Delhi–Mumbai Expressway passes close by, and NH-48 is a short hop through Gurugram. Carriers load here for Jaipur, Mumbai, Pune, Bengaluru, Hyderabad, Chandigarh and the Punjab and Haryana cities. We collect the car from your society or house in Sohna, photograph its condition and fuel level before loading, and move it on an open or a closed carrier. Bikes are packed with foam and corrugated sheets and can travel with your household goods in one booking.'],
            ['Factory, Shop and Office Moves in IMT Sohna', 'IMT Sohna and the units along the Sohna–Nuh road mean a steady flow of commercial moves alongside household ones. We shift office furniture and IT equipment, shop stock and fittings, and factory racking, tools and machinery, with labelled packing so the new premises can be set up in the right order. Unit moves are usually planned for a weekend or a night window so production is not interrupted, and we provide the invoice and transport documents your accounts team needs.'],
            ['Sohna to Gurugram, Delhi and Faridabad Shifting', 'Most Sohna bookings are short NCR moves: up the elevated road into Gurugram, across to Faridabad and Ballabgarh, or into South Delhi and Noida. These are normally packed, loaded and delivered the same day, and a 1 BHK or a part-load can be finished in a single trip. Longer routes — Jaipur, Chandigarh, Lucknow, Mumbai, Bengaluru — are quoted with an estimated transit window and tracked with your Bilty (LR) number. Sohna se Gurgaon ya Delhi ka chhota shift bhi hum usi din kar dete hain.'],
        ],
        'faqs' => [
            ['How quickly can you reach Sohna for a survey or a move?', 'Sohna is a short run from Gurugram on the elevated road, so a supervisor can usually come for a survey the same day or the next. For a small part-load — a bike, a fridge, a few cartons — a phone call with a clear list is normally enough for a written quotation without a visit.'],
            ['Do you pick up from the villages around Sohna?', 'Yes. We collect from Bhondsi, Ghamroj, Damdama, Raisina, Tikli, Alipur and the villages along the Sohna–Nuh and Sohna–Palwal roads. Tell us the exact location when you book so we send a vehicle that can reach the lane, and we bring the packing material with us.'],
            ['Can you handle a flat shift from a new Sohna Road society with gate pass and lift rules?', 'Yes. Most of the new societies in and around Sohna need a gate pass and a booked service lift, and some allow moving only within a fixed time window. Share the society rules when you book and we plan the day around them, bringing lift and floor protection where the RWA asks for it.'],
        ],
    ],
];

// Typical transit from Haryana by road (estimates shown on every city page)
$haryanaRoutes = [
    ['Delhi NCR', '1 day'],
    ['Chandigarh / Mohali', '1–2 days'],
    ['Jaipur', '1–2 days'],
    ['Ludhiana / Amritsar', '1–2 days'],
    ['Lucknow', '2–3 days'],
    ['Ahmedabad', '3–4 days'],
    ['Mumbai / Pune', '4–5 days'],
    ['Kolkata', '4–5 days'],
    ['Hyderabad', '4–5 days'],
    ['Bengaluru / Chennai', '5–7 days'],
];

function haryana_city_url($slug) {
    return '/packers-and-movers-' . $slug;
}
