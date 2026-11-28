<?php
// Route landing pages: /packers-and-movers-{from}-to-{to}, rendered by route.php
// (city.php hands these slugs over). 'from' is a city slug in $locCities, or a
// region hub slug in $locations (chandigarh, mumbai, goa…) for "<region> to X" searches;
// 'to_page' is the destination's own local page slug, if we have one.
// Only state distances, roads and timings you are confident are true.
$routePages = [
    'hisar-to-delhi' => [
        'from' => 'hisar', 'to' => 'Delhi', 'to_page' => '',
        'title' => 'Packers and Movers from Hisar to Delhi | Home, Car & Bike',
        'desc' => 'Packers and movers from Hisar to Delhi: house shifting, car and bike transport along NH-9 in about a day, with insurance and a free written quote.',
        'distance' => 'About 165–175 km by road', 'via' => 'NH-9 through Hansi, Rohtak and Bahadurgarh', 'transit' => 'Usually delivered the same day or next day',
        'intro' => 'Hisar to Delhi is the route we run more than any other. Our Haryana office is opposite Hisar Cantt, so the survey, packing and loading are done by our own local team, and the truck goes straight down NH-9 through Hansi, Rohtak and Bahadurgarh into Delhi. For most households that means goods are packed and loaded in Hisar one day and unloaded in Delhi the same evening or the next morning, without sitting in a godown on the way.',
        'sections' => [
            ['House Shifting from Hisar to Delhi', 'A Hisar to Delhi move usually starts with a free survey at your house, after which you get a written quotation that lists packing, labour, transport and insurance separately. On the day, furniture is dismantled and wrapped, the kitchen and fragile items are packed in cartons with bubble wrap, and every carton is labelled by room. Because the run is short, most moves do not need a second vehicle or a transfer on the way: the same truck that leaves your street in Hisar arrives at your new address in Delhi, and the same crew details are shared with you for the whole journey.'],
            ['Car and Bike Transport from Hisar to Delhi', 'If you are moving to Delhi for work or a posting, you can send your car on a carrier instead of driving it yourself. We photograph the car at your Hisar address, note the fuel level and any existing marks, and deliver it to your Delhi address checked against the same report. Bikes and scooters are packed in foam, bubble wrap and corrugated sheets and can travel along with your household goods in the same truck, which is usually cheaper than booking them separately.'],
            ['Delivery Anywhere in Delhi', 'We deliver to every part of Delhi — South and West Delhi, Dwarka, Rohini, Pitampura, Janakpuri, Laxmi Nagar and the rest — as well as onward to Noida, Ghaziabad and Faridabad. Many Delhi societies and DDA flats need a gate pass, a fixed unloading time or a booked lift, and some roads restrict heavy vehicles during the day. Share those details when you book and we plan the arrival time and the vehicle size around them, switching to a smaller vehicle for the last stretch where a lane is too narrow for the truck.'],
            ['Hisar Se Delhi Saman Shift Karna', 'Hisar se Delhi ghar ka saman, car ya bike bhejni ho, to hamari Hisar team survey se le kar Delhi mein unloading tak sab sambhalti hai. Zyada tar saman usi din ya agle din Delhi pahunch jata hai. Booking se pehle likhit quotation milta hai, baad mein koi extra charge nahi.'],
        ],
        'faqs' => [
            ['How long does shifting from Hisar to Delhi take?', 'Hisar to Delhi is about 165–175 km by road on NH-9. Most household moves are loaded in Hisar and delivered in Delhi the same day or the next morning, depending on when loading finishes and on Delhi\'s entry timings for trucks. We confirm the delivery window when you book.'],
            ['What decides the cost of packers and movers from Hisar to Delhi?', 'The volume of goods (a few cartons, a 1 BHK or a 3 BHK), the floor and lift at both ends, how much packing is needed, and whether a car or bike is going too. We give a free written quotation after a survey or a video call, so the price is fixed before you book.'],
            ['Can you send just a car or a bike from Hisar to Delhi?', 'Yes. A car goes on a carrier with doorstep pickup in Hisar and delivery in Delhi, and a bike can be sent on its own as a packed parcel. Both are covered by transit insurance on request.'],
            ['Do you also deliver from Hisar to Noida, Ghaziabad or Faridabad?', 'Yes. From Delhi the same truck carries on to Noida, Ghaziabad or Faridabad, and those deliveries usually fall within a few hours of the Delhi window. For Gurugram, see our Hisar to Gurgaon page.'],
        ],
    ],
    'hisar-to-gurgaon' => [
        'from' => 'hisar', 'to' => 'Gurgaon', 'to_page' => 'gurugram',
        'title' => 'Packers and Movers from Hisar to Gurgaon | Home, Car & Bike',
        'desc' => 'Packers and movers from Hisar to Gurgaon (Gurugram): flat shifting, car and bike transport, usually in a day, with insurance and a free written quote.',
        'distance' => 'About 175–190 km by road', 'via' => 'NH-9 to Rohtak, then on towards Gurugram', 'transit' => 'Usually delivered the same day or next day',
        'intro' => 'A lot of Hisar families have someone working in Gurugram, and Hisar to Gurgaon is one of our most regular runs. Our Haryana office is opposite Hisar Cantt, so the survey, packing and loading are done by our own Hisar team, and the truck heads down NH-9 to Rohtak and on to Gurugram. Most household moves are loaded in Hisar and unloaded at your new flat the same evening or the next morning.',
        'sections' => [
            ['Flat Shifting from Hisar to Gurgaon', 'Most people moving from Hisar to Gurgaon are going from a house with a courtyard or a builder floor into a high-rise society flat, and that changes how the move is planned. We pack furniture, the kitchen and fragile items at your Hisar home, label every carton by room, and dismantle beds and wardrobes so they fit into a service lift at the other end. You get a written quotation after a free survey, with packing, labour, transport and insurance listed separately, so the price is clear before you book.'],
            ['Gurgaon Societies: Gate Passes, Lifts and Timings', 'Almost every society in Gurgaon — along Golf Course Road and Sohna Road, in the DLF Phases, on Dwarka Expressway and in the new sectors — asks for a gate pass, a booked service lift and sometimes a fixed unloading window. Tell us your society rules when you book and we time the truck to arrive inside that window, bring lift and floor protection where the RWA asks for it, and send the crew size the lift and floor actually need.'],
            ['Car and Bike Transport from Hisar to Gurgaon', 'Your car can travel on a carrier from your Hisar address to your Gurgaon society, photographed and checked for fuel level and existing marks before loading and checked again at delivery. Bikes and scooters are packed in foam, bubble wrap and corrugated sheets and can ride in the same truck as your household goods, so the whole move is one booking and one delivery.'],
            ['Hisar Se Gurgaon Shifting', 'Hisar se Gurgaon flat mein shift ho rahe hain? Hamari Hisar team saman pack karke usi din ya agle din aapki society tak pahuncha deti hai, gate pass aur lift timing ke hisaab se. Car aur bike bhi saath mein bhej sakte hain. Free quotation ke liye call karein.'],
        ],
        'faqs' => [
            ['How long does shifting from Hisar to Gurgaon take?', 'Hisar to Gurgaon is about 175–190 km by road, depending on where in Gurugram you are going. Most household moves are loaded in Hisar and delivered the same day or the next morning, depending on when loading finishes and on your society\'s unloading hours.'],
            ['What is the cost of packers and movers from Hisar to Gurgaon?', 'It depends on how much you are moving, the floor and lift at both ends, the packing needed and whether a car or bike is going too. We give a free written quotation after a survey or video call, so the price is fixed before you book.'],
            ['Can you handle the gate pass and service lift in my Gurgaon society?', 'Yes. Share your society\'s rules and lift timings when you book, and we plan the arrival and crew around them, with lift and floor protection where the RWA asks for it.'],
            ['Do you also move goods from Gurgaon back to Hisar?', 'Yes. We run the route in both directions, so you can book a Gurgaon to Hisar move the same way, with pickup from your society and delivery to your home in Hisar.'],
        ],
    ],
    'hisar-to-chandigarh' => [
        'from' => 'hisar', 'to' => 'Chandigarh', 'to_page' => '',
        'title' => 'Packers and Movers Hisar to Chandigarh | Home, Car & Bike',
        'desc' => 'Packers and movers from Hisar to Chandigarh: house shifting, car and bike transport, delivery in Mohali, Panchkula and Zirakpur too. Free written quote.',
        'distance' => 'About 245–265 km by road', 'via' => 'Usually through Narwana and Kaithal, or Jind and Patiala', 'transit' => 'Usually delivered the next day',
        'intro' => 'Hisar to Chandigarh is one of the routes we run most from our Haryana office, which is opposite Hisar Cantt. The survey, packing and loading are done by our own Hisar team, and the truck goes north through Narwana and Kaithal, or through Jind and Patiala, into the tricity. Most household moves are packed and loaded in Hisar one day and unloaded in Chandigarh, Mohali, Panchkula or Zirakpur the next morning.',
        'sections' => [
            ['House Shifting from Hisar to Chandigarh', 'A Hisar to Chandigarh move starts with a free survey at your house, after which you get a written quotation listing packing, labour, transport and insurance separately. On the day, furniture is dismantled and wrapped, the kitchen and fragile items are packed in cartons with bubble wrap, and every carton is labelled by the room it belongs to. The distance is short enough that the same truck and the same crew that load in Hisar unload at your new address, with no godown stop and no transfer on the way.'],
            ['Delivery in Chandigarh, Mohali, Panchkula and Zirakpur', 'Most people moving to Chandigarh for a job or a posting actually end up in the wider tricity, so we deliver to the Chandigarh sectors, Mohali and its phases, Panchkula, Zirakpur and New Chandigarh under the same booking. Many tricity societies and government flats need a gate pass, a booked lift or a fixed unloading window. Share those details when you book and we time the arrival around them, and send a smaller vehicle for the last stretch where a lane or basement ramp is too tight for the truck.'],
            ['Car and Bike Transport from Hisar to Chandigarh', 'If you would rather not drive 250 km yourself after a transfer, your car can go on a carrier. We photograph it at your Hisar address, note the fuel level and any existing marks, and check it against the same report when it is delivered in the tricity. Bikes and scooters are packed in foam, bubble wrap and corrugated sheets and can ride in the same truck as your household goods, which is cheaper than booking them separately.'],
            ['Hisar Se Chandigarh Saman Shift Karna', 'Hisar se Chandigarh, Mohali, Panchkula ya Zirakpur ghar ka saman bhejna ho, to hamari Hisar team packing se le kar unloading tak sab sambhalti hai. Zyada tar saman agle din pahunch jata hai. Car aur bike bhi saath bhej sakte hain, aur booking se pehle likhit quotation milta hai.'],
        ],
        'faqs' => [
            ['How long does shifting from Hisar to Chandigarh take?', 'Hisar to Chandigarh is roughly 245–265 km by road depending on the route taken. Most household moves are loaded in Hisar and delivered the next morning, and a small shift that is loaded early can reach the same evening. We confirm the delivery window when you book.'],
            ['What decides the cost of packers and movers from Hisar to Chandigarh?', 'The volume of goods, the floor and lift at both ends, how much packing is needed, and whether a car or bike is going too. You get a free written quotation after a survey or a video call, so the price is fixed before you book.'],
            ['Do you deliver to Mohali, Panchkula and Zirakpur as well?', 'Yes. Chandigarh, Mohali, Panchkula, Zirakpur and New Chandigarh are all covered in the same booking, with the arrival planned around your society or department\'s unloading rules.'],
            ['Can you move just a few items for a student going to Chandigarh?', 'Yes. A bike, a mattress, a study table and a few cartons from a Hisar home to a hostel, PG or flat in the tricity is booked as a part-load, so you pay for the space actually used instead of a full truck.'],
        ],
    ],
    'amritsar-to-delhi' => [
        'from' => 'amritsar', 'to' => 'Delhi', 'to_page' => '',
        'title' => 'Packers and Movers from Amritsar to Delhi | Home, Car & Bike',
        'desc' => 'Packers and movers from Amritsar to Delhi: house shifting, car and bike transport down the GT Road, usually delivered next day, with a free written quote.',
        'distance' => 'About 450–470 km by road', 'via' => 'GT Road through Jalandhar, Ludhiana, Ambala and Panipat', 'transit' => 'Usually delivered the next day',
        'intro' => 'Amritsar to Delhi is one of the busiest routes in north India, and one we run from Amritsar all the time. Our local team surveys and packs your home in Amritsar, and the truck goes down the GT Road through Jalandhar, Ludhiana, Ambala and Panipat into Delhi. Most household moves are loaded in Amritsar one day and unloaded in Delhi the next.',
        'sections' => [
            ['House Shifting from Amritsar to Delhi', 'After a free survey you get a written quotation that lists packing, labour, transport and insurance separately. On the day, furniture is dismantled and wrapped, the kitchen and fragile items are packed in cartons, and every carton is labelled by room. If your Amritsar home is in the walled city, we carry goods out to where the truck can wait.'],
            ['Car and Bike Transport from Amritsar to Delhi', 'Instead of driving 450 km, send the car on a carrier. We photograph it at your Amritsar address, note the fuel level and existing marks, and deliver it to your Delhi address checked against the same report. Bikes are packed in foam and corrugated sheets and can travel with your household goods.'],
            ['Delivery Across Delhi NCR', 'We deliver to every part of Delhi and onward to Noida, Ghaziabad, Gurugram and Faridabad, planning the arrival around society gate passes, lift slots and Delhi\'s truck entry timings.'],
            ['Amritsar Se Delhi Saman Shift Karna', 'Amritsar se Delhi ghar ka saman, car ya bike bhejni ho to hamari Amritsar team survey se le kar Delhi mein unloading tak sab sambhalti hai. Zyada tar saman agle din Delhi pahunch jata hai.'],
        ],
        'faqs' => [
            ['How long does shifting from Amritsar to Delhi take?', 'Amritsar to Delhi is about 450–470 km by road. Most household moves are loaded in Amritsar and delivered in Delhi the next day, depending on loading time and Delhi\'s truck entry timings.'],
            ['What decides the cost of packers and movers from Amritsar to Delhi?', 'The volume of goods, the floor and lift at both ends, the packing needed and whether a car or bike is going too. You get a free written quotation before you book.'],
            ['Can you send just a car from Amritsar to Delhi?', 'Yes. A car goes on a carrier with doorstep pickup in Amritsar and delivery in Delhi, with a condition report at both ends.'],
        ],
    ],
    'gurugram-to-bangalore' => [
        'from' => 'gurugram', 'to' => 'Bangalore', 'to_page' => '',
        'title' => 'Packers and Movers Gurgaon to Bangalore | Home, Car & Bike',
        'desc' => 'Packers and movers from Gurgaon to Bangalore: flat shifting, car and bike transport by road with insurance, tracking and a free written quote. Usually 4–6 days.',
        'distance' => 'About 2,100–2,200 km by road', 'via' => 'Highway route through central India', 'transit' => 'Usually 4–6 days by road',
        'intro' => 'Gurgaon to Bangalore is one of the most common job-change routes in the country, and one of our regular long-distance runs. We pack your Gurgaon flat, load it in a closed truck, and deliver it to your new home in Bangalore, with a Bilty (LR) number so you can follow the shipment the whole way.',
        'sections' => [
            ['Flat Shifting from Gurgaon to Bangalore', 'Most Gurgaon moves start in a high-rise society, so we plan around the gate pass and lift slot, dismantle beds and wardrobes, and pack the kitchen, electronics and fragile items in cartons with bubble wrap and corrugated sheets. For a long road journey the packing matters more than anything, so everything is wrapped and labelled to survive about 2,000 km.'],
            ['Car Transport from Gurgaon to Bangalore', 'Driving 2,000 km is tiring and costly, so most people send the car on a carrier. We photograph the car at your society, note the fuel level and existing marks, and deliver it to your Bangalore address checked against the same report. Choose an open carrier, or a closed one if you want the car covered for the whole trip.'],
            ['Bike Transport and Part-Loads', 'Bikes travel packed in foam and corrugated sheets, with your household goods or on their own. If you are moving only a few items, a part-load shares the truck with other goods going to Bangalore, so you pay for the space used.'],
            ['Delivery in Bangalore', 'We deliver to every part of Bangalore, including Whitefield, Electronic City, Marathahalli, HSR Layout, Koramangala and Hebbal, and plan the arrival around your new society\'s rules.'],
        ],
        'faqs' => [
            ['How many days does shifting from Gurgaon to Bangalore take?', 'Gurgaon to Bangalore is about 2,100–2,200 km by road, and household goods usually arrive in 4–6 days. We confirm the delivery window when you book.'],
            ['What is the cost of packers and movers from Gurgaon to Bangalore?', 'It depends on the volume of goods, whether a car or bike is going, the packing needed and the floor and lift at both ends. You get a free written quotation before you book, with every charge listed.'],
            ['Can I track my goods from Gurgaon to Bangalore?', 'Yes. Every shipment has a Bilty (LR) number you can enter on our tracking page.'],
        ],
    ],
    'faridabad-to-bangalore' => [
        'from' => 'faridabad', 'to' => 'Bangalore', 'to_page' => '',
        'title' => 'Packers and Movers Faridabad to Bangalore | Home, Car & Bike',
        'desc' => 'Packers and movers from Faridabad to Bangalore: house shifting, car and bike transport by road with insurance and tracking, usually in 4–6 days. Free quote.',
        'distance' => 'About 2,050–2,150 km by road', 'via' => 'Highway route south through central India', 'transit' => 'Usually 4–6 days by road',
        'intro' => 'Many Faridabad families move to Bangalore for work, and we run the route regularly. We pack your house in Faridabad, from the older sectors and NIT to Greater Faridabad\'s new towers, and deliver it to your new home in Bangalore with a Bilty (LR) number to track the shipment.',
        'sections' => [
            ['House Shifting from Faridabad to Bangalore', 'After a free survey you get a written quotation. On the day we dismantle and wrap furniture, pack the kitchen, electronics and fragile items in cartons, and label each carton by room. For a 2,000 km journey everything is packed to travel safely in a closed truck.'],
            ['Car and Bike Transport from Faridabad to Bangalore', 'Your car goes on an open or closed carrier, photographed and checked at pickup and delivery, and bikes are packed and can travel with your household goods. Sending both with the household is usually cheaper than booking them separately.'],
            ['Delivery Across Bangalore', 'We deliver to Whitefield, Electronic City, Sarjapur Road, Marathahalli, HSR Layout, Hebbal and every other part of Bangalore, planned around your new society\'s gate pass and lift timings.'],
        ],
        'faqs' => [
            ['How long does a move from Faridabad to Bangalore take?', 'Faridabad to Bangalore is about 2,050–2,150 km by road, and household goods usually arrive in 4–6 days.'],
            ['What does shifting from Faridabad to Bangalore cost?', 'It depends on the volume of goods, the packing needed, the floor and lift at both ends and whether a car or bike is included. You get a free written quotation first.'],
            ['Can I send only a bike from Faridabad to Bangalore?', 'Yes. Bikes are packed and sent by road on their own or with your household goods.'],
        ],
    ],
    'hisar-to-bangalore' => [
        'from' => 'hisar', 'to' => 'Bangalore', 'to_page' => '',
        'title' => 'Packers and Movers Hisar to Bangalore | Home, Car & Bike',
        'desc' => 'Packers and movers from Hisar to Bangalore: house shifting, car and bike transport by road from our Hisar office, with insurance and tracking. Usually 5–7 days.',
        'distance' => 'About 2,300–2,400 km by road', 'via' => 'NH-9 to Delhi NCR, then the highway route south', 'transit' => 'Usually 5–7 days by road',
        'intro' => 'More and more Hisar families have someone working in Bangalore, and we move households, cars and bikes between the two regularly. Our Haryana office is opposite Hisar Cantt, so the survey and packing are done by our own Hisar team, and the shipment travels by road with a Bilty (LR) number you can track.',
        'sections' => [
            ['House Shifting from Hisar to Bangalore', 'A supervisor from our Hisar office can survey your home before the move, and you get a written quotation that lists packing, labour, transport and insurance. For a journey of over 2,000 km, furniture is dismantled and wrapped and the kitchen, electronics and fragile items are packed in cartons so they arrive as they left.'],
            ['Car Transport from Hisar to Bangalore', 'We collect the car from your Hisar address, photograph its condition and fuel level, and move it on an open or closed carrier to your Bangalore address, where it is checked against the same report.'],
            ['Bike Transport and Student Moves', 'Students and young professionals going from Hisar to Bangalore often send just a bike and some cartons. We book that as a part-load, so you pay only for the space used.'],
        ],
        'faqs' => [
            ['How many days does shifting from Hisar to Bangalore take?', 'Hisar to Bangalore is about 2,300–2,400 km by road, and household goods usually arrive in 5–7 days. We confirm the window when you book.'],
            ['Can someone from your Hisar office survey my house first?', 'Yes. Our office is opposite Hisar Cantt, so a supervisor can visit before a big move and give a written quotation.'],
            ['Can I send my car from Hisar to Bangalore?', 'Yes. Cars go on an open or closed carrier with doorstep pickup and delivery and a condition report at both ends.'],
        ],
    ],
    'panaji-to-bangalore' => [
        'from' => 'panaji', 'to' => 'Bangalore', 'to_page' => '',
        'title' => 'Packers and Movers Goa to Bangalore | Home, Car & Bike',
        'desc' => 'Packers and movers from Goa to Bangalore: house and villa shifting, car and bike transport by road, monsoon-safe packing, usually 1–2 days. Free written quote.',
        'distance' => 'About 560–600 km by road', 'via' => 'Through Belagavi and Hubballi', 'transit' => 'Usually 1–2 days by road',
        'intro' => 'Goa to Bangalore is a short long-distance move, and one of the most searched routes out of Goa. We pack your flat, house or villa anywhere in Goa, from Panjim and Porvorim to Margao and the coastal villages, and the truck goes up through Belagavi and Hubballi to Bangalore, usually arriving in one to two days.',
        'sections' => [
            ['House and Villa Shifting from Goa to Bangalore', 'Goa homes often have humid storage and a lot of wooden furniture, so we wrap everything in plastic sheeting and stretch film and seal cartons before the climb up the ghats. Furniture is dismantled and labelled, and fragile items are packed with bubble wrap and corrugated sheets.'],
            ['Car Transport from Goa to Bangalore', 'Many people who spend time in Goa send a car to Bangalore on a carrier rather than driving the ghat roads. We photograph the car and note its fuel level before loading and check it again at delivery.'],
            ['Bike Transport from Goa', 'Bikes and scooters from Goa are packed in foam and corrugated sheets and sent to Bangalore on their own or with your household goods.'],
        ],
        'faqs' => [
            ['How long does a move from Goa to Bangalore take?', 'Goa to Bangalore is about 560–600 km by road, and most household moves are delivered in 1–2 days.'],
            ['Can you send my car from Goa to Bangalore?', 'Yes. Cars go on an open or closed carrier with doorstep pickup in Goa and delivery in Bangalore.'],
            ['Do you pick up from anywhere in Goa?', 'Yes. We pick up from Panjim, Porvorim, Mapusa, Calangute, Margao, Vasco, Ponda and the rest of Goa.'],
        ],
    ],
    'chandigarh-to-delhi' => [
        'from' => 'chandigarh', 'to' => 'Delhi', 'to_page' => '',
        'title' => 'Packers and Movers from Chandigarh to Delhi | Home, Car & Bike',
        'desc' => 'Packers and movers from Chandigarh, Mohali and Panchkula to Delhi: house shifting, car and bike transport on NH-44, usually delivered the same or next day.',
        'distance' => 'About 245–260 km by road', 'via' => 'NH-44 through Ambala, Karnal and Panipat', 'transit' => 'Usually delivered the same day or next day',
        'intro' => 'Chandigarh to Delhi is one of the busiest moving routes in north India: people move for jobs in Delhi NCR, and families move between the tricity and the capital all year. We pack your home anywhere in Chandigarh, Mohali, Panchkula or Zirakpur, and the truck goes down NH-44 through Ambala, Karnal and Panipat into Delhi, usually arriving the same evening or the next morning.',
        'sections' => [
            ['House and Flat Shifting from Chandigarh to Delhi', 'Chandigarh\'s sector houses usually let a truck stand at the gate, while Mohali, Zirakpur and New Chandigarh are mostly societies with gate passes and lift slots. We plan for both, dismantle and wrap furniture, pack the kitchen and fragile items in cartons, and label every carton by room. You get a written quotation before you book that lists packing, labour, transport and insurance separately.'],
            ['Car and Bike Transport from Chandigarh to Delhi', 'Instead of driving, send the car on a carrier: we photograph it at pickup, note the fuel level and marks, and deliver it to your Delhi address checked against the same report. Bikes are packed in foam and corrugated sheets and can travel with your household goods.'],
            ['Delivery Across Delhi NCR', 'We deliver to every part of Delhi and to Noida, Ghaziabad, Gurugram and Faridabad, timing the arrival around your society\'s rules and Delhi\'s truck entry hours.'],
            ['Chandigarh Se Delhi Shifting', 'Chandigarh, Mohali ya Panchkula se Delhi ghar ka saman, car ya bike bhejni ho to hum packing se delivery tak sab sambhalte hain. Zyada tar saman usi din ya agle din Delhi pahunch jata hai.'],
        ],
        'faqs' => [
            ['How long does shifting from Chandigarh to Delhi take?', 'Chandigarh to Delhi is about 245–260 km on NH-44, and most household moves are delivered the same day or the next morning, depending on loading time and Delhi\'s truck entry timings.'],
            ['Do you pick up from Mohali, Panchkula and Zirakpur for Delhi?', 'Yes. We pick up from anywhere in the tricity, including Mohali, Panchkula, Zirakpur, Kharar and New Chandigarh.'],
            ['What is the cost of packers and movers from Chandigarh to Delhi?', 'It depends on the volume of goods, the floor and lift at both ends, the packing needed and whether a car or bike is included. You get a free written quotation before you book.'],
        ],
    ],
    'ludhiana-to-delhi' => [
        'from' => 'ludhiana', 'to' => 'Delhi', 'to_page' => '',
        'title' => 'Packers and Movers Ludhiana to Delhi | Home, Car & Bike',
        'desc' => 'Packers and movers from Ludhiana to Delhi: house shifting, car and bike transport down the GT Road, usually delivered next day, with a free written quote.',
        'distance' => 'About 310–330 km by road', 'via' => 'GT Road (NH-44) through Ambala, Karnal and Panipat', 'transit' => 'Usually delivered the next day',
        'intro' => 'Ludhiana to Delhi is one of the busiest freight and household routes in north India, and the truck runs straight down the GT Road through Ambala, Karnal and Panipat. We survey and pack your home in Ludhiana, load it, and deliver it in Delhi or the NCR. Most household moves are delivered the next day, and a small load that is on the road early can arrive the same evening.',
        'sections' => [
            ['House Shifting from Ludhiana to Delhi', 'After a free survey or video call you get a written quotation that lists packing, labour, transport and insurance separately. Furniture is dismantled and wrapped, the kitchen and fragile items go into cartons, and every carton is labelled by room, so unpacking in Delhi goes quickly. We pick up from Sarabha Nagar, Model Town, BRS Nagar, Dugri, Pakhowal Road and the other parts of Ludhiana, and can plan around a society gate pass or a lift slot.'],
            ['Car and Bike Transport from Ludhiana to Delhi', 'Instead of driving 310 km after a transfer, send the car on a carrier. We photograph it at your Ludhiana address, note the fuel level and any existing marks, and deliver it in Delhi checked against the same report. Bikes are packed in foam and corrugated sheets and go as a road parcel, alone or with your household goods, and transit insurance covers the vehicle on the road.'],
            ['Delivery in Delhi, Gurugram, Noida and Faridabad', 'We deliver to every part of Delhi and onward to Gurugram, Noida, Ghaziabad and Faridabad under the same booking. The arrival is planned around the society\'s gate pass, lift slots and Delhi\'s truck entry timings, which is the main reason a Delhi drop is sometimes the next morning even when the truck reaches the city overnight.'],
            ['Ludhiana Se Delhi Saman Shift Karna', 'Ludhiana se Delhi ghar ka saman, car ya bike bhejni ho to hamari team survey se le kar Delhi mein unloading tak sab sambhalti hai. Zyada tar saman agle din Delhi pahunch jata hai, aur booking se pehle likhit quotation mil jata hai.'],
        ],
        'faqs' => [
            ['How long does shifting from Ludhiana to Delhi take?', 'Ludhiana to Delhi is about 310–330 km by road. Most household moves are loaded in Ludhiana and delivered in Delhi the next day, depending on loading time and on Delhi\'s truck entry timings. We confirm the date when you book.'],
            ['What decides the cost of packers and movers from Ludhiana to Delhi?', 'The volume of goods, the floor and lift at both ends, the packing needed and whether a car or bike is going too. You get a free written quotation before you book, so the price is fixed before anything is loaded.'],
            ['Can you send just a car or bike from Ludhiana to Delhi?', 'Yes. A car goes on a carrier and a bike as a packed road parcel, with doorstep pickup in Ludhiana, delivery in Delhi and a condition report at both ends.'],
            ['Can you move a few items for a student going from Ludhiana to Delhi?', 'Yes. A bike, a mattress and a few cartons from a Ludhiana home or PG to a hostel or flat in Delhi is booked as a part-load, so you pay for the space used rather than a full truck.'],
        ],
    ],
    'amritsar-to-chandigarh' => [
        'from' => 'amritsar', 'to' => 'Chandigarh', 'to_page' => '',
        'title' => 'Packers and Movers Amritsar to Chandigarh | Home, Car & Bike',
        'desc' => 'Packers and movers from Amritsar to Chandigarh: house shifting, car and bike transport, delivery in Mohali, Panchkula and Zirakpur too. Free written quote.',
        'distance' => 'About 225–250 km by road', 'via' => 'Usually through Jalandhar and Ludhiana, then Kharar into the tricity', 'transit' => 'Usually delivered the same or next day',
        'intro' => 'Amritsar to Chandigarh is a route we run often from our Amritsar office. The survey, packing and loading are done by our own team in Amritsar, and the truck heads down the highway through Jalandhar and Ludhiana into the tricity. Most household moves are loaded in Amritsar one day and unloaded in Chandigarh, Mohali, Panchkula or Zirakpur the same evening or next morning, depending on the load and the start time.',
        'sections' => [
            ['House Shifting from Amritsar to Chandigarh', 'A move starts with a free survey, after which you get a written quotation that lists packing, labour, transport and insurance separately. Furniture is dismantled and wrapped, the kitchen and fragile items go into cartons with bubble wrap, and every carton is labelled by room. The distance is short enough for the same truck and crew to load in Amritsar and unload at your new address, with no godown stop on the way.'],
            ['Delivery in Chandigarh, Mohali, Panchkula and Zirakpur', 'Most people moving from Amritsar for work or a posting end up somewhere in the wider tricity, so we deliver to the Chandigarh sectors, Mohali and its phases, Panchkula, Zirakpur and New Chandigarh under one booking. Many societies need a gate pass or a booked lift; share those details when you book and we plan the arrival around them.'],
            ['Car and Bike Transport from Amritsar to Chandigarh', 'If you would rather not drive 230 km after a move, the car can go on a carrier. We photograph it at your Amritsar address, note the fuel level and existing marks, and check it against the same report on delivery. Bikes and scooters are packed in foam and corrugated sheets and can travel with your household goods.'],
            ['Amritsar Se Chandigarh Saman Shift Karna', 'Amritsar se Chandigarh, Mohali, Panchkula ya Zirakpur ghar ka saman bhejna ho, to hamari Amritsar team packing se unloading tak sab sambhalti hai. Zyada tar saman usi din ya agle din pahunch jata hai. Car aur bike bhi saath bhej sakte hain.'],
        ],
        'faqs' => [
            ['How long does shifting from Amritsar to Chandigarh take?', 'Amritsar to Chandigarh is roughly 225–250 km by road. A household move loaded early can reach the tricity the same evening, and larger loads are usually delivered the next morning. We confirm the window when you book.'],
            ['What decides the cost of packers and movers from Amritsar to Chandigarh?', 'The volume of goods, the floor and lift at both ends, how much packing is needed, and whether a car or bike is going too. You get a free written quotation after a survey or video call, so the price is fixed before you book.'],
            ['Do you deliver to Mohali, Panchkula and Zirakpur as well?', 'Yes. Chandigarh, Mohali, Panchkula, Zirakpur and New Chandigarh are all covered in the same booking, with the arrival planned around your society rules.'],
            ['Can you send just a bike from Amritsar to Chandigarh?', 'Yes. A bike is packed and sent by road with transit insurance, either alone or with a household load, which is usually cheaper than booking it separately.'],
        ],
    ],
];
