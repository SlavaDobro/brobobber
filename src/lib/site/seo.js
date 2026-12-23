// Search titles and descriptions of single pages, by slug (SEO plan, December 2026 – January 2027).
// Every fact is taken from the project's own card. A page without an entry gets a generated pair;
// in WordPress the "Для поиска" fields of a project, model or service win over this list.

/** @type {Record<string, { title: string, description: string }>} */
export const seoTexts = {
  'harley-davidson-sportster': {
    title: 'Кастом Harley-Davidson Sportster: проекты и тюнинг — Brobobber',
    description: 'Тюнинг Harley-Davidson Sportster в мастерской Brobobber в Москве: проекты с фото, от небольших доработок до полной пересборки. Посадка, покраска, свет, выхлоп и ходовая.',
  },
  'harley-davidson-sportster-883': {
    title: 'Harley-Davidson Sportster 883: чёрный боббер — Brobobber',
    description: 'Кастом Harley-Davidson Sportster 883: покраска в чёрный глянец, укороченные крылья, выхлоп Vance & Hines, прямой руль, LED-оптика и резина Avon Cobra. Фото проекта.',
  },
  'harley-davidson-sportster-1200-2019': {
    title: 'Harley-Davidson Sportster 1200 2019: покраска и новый свет — Brobobber',
    description: 'Доработка Harley-Davidson Sportster 1200 2019 года: покрасили бак и боковые крышки, поменяли руль, поставили белобокую резину и новый свет, сделали полное ТО и детейлинг.',
  },
  'harley-davidson-sportster-883-2008': {
    title: 'Боббер из Harley-Davidson Sportster 883 2008 года — Brobobber',
    description: 'Sportster 883 2008 года переделали в боббер: руль-палка, выхлоп Vance & Hines, заднее крыло своего изготовления, лифт бака, сиденье в ромб на пружинах. Фото проекта и список работ.',
  },
  'harley-davidson-48-nardo-gray': {
    title: 'Harley-Davidson 48 в цвете Nardo Gray: кастом-боббер — Brobobber',
    description: 'Harley-Davidson 48 Nardo Gray: разобрали и покрасили больше 50 деталей, поставили прямой руль, сиденье-боббер в ромб, выхлоп Vance & Hines, LED-оптику и форварды. Фото проекта.',
  },
  'harley-davidson-sportster-1200-full-back': {
    title: 'Harley-Davidson Sportster 1200 Full Back: фото кастома — Brobobber',
    description: 'Sportster 1200 Full Back переделывали ради удобства: перенесли спидометр, поставили беспроводную зарядку, обновили свет и заднюю часть, доработали раму и посадку. Фото проекта.',
  },
  'harley-davidson-1200-roadster': {
    title: 'Harley-Davidson 1200 Roadster в матовом синем цвете — Brobobber',
    description: 'Кастом Harley-Davidson 1200 Roadster: матовый синий цвет, руль Z-bar, выхлоп Vance & Hines, своё заднее крыло, сиденье на пружинах, сигнализация с бесключевым доступом.',
  },
  'harley-davidson-forty-eight-white': {
    title: 'Harley-Davidson Sportster 1200 White: молочный боббер — Brobobber',
    description: 'Sportster 1200 2015 года после полной пересборки: бак в молочном цвете, выхлоп Vance & Hines Shortshot, сиденье-боббер на пружинах, перебранная вилка и новые амортизаторы.',
  },
  'harley-davidson-scrambler': {
    title: 'Скремблер Harley-Davidson с оранжевым баком — Brobobber',
    description: 'Скремблер на базе Harley-Davidson: увеличенные клиренс и ход подвески, руль Z-bar, эндуро-подножки, решётка на фаре, выхлоп Vance & Hines Shortshot, золотая цепь. Фото проекта.',
  },
  'harley-davidson-sportster-48-2026': {
    title: 'Harley-Davidson Sportster 48: перекраска и низкая посадка — Brobobber',
    description: 'Комплексный тюнинг Harley-Davidson Sportster 48: полная перекраска, заниженная посадка, кастомное седло, новый руль и выхлоп, переделанная проводка, поворотники со стоп-габаритом.',
  },
  'suzuki-boulevard': {
    title: 'Тюнинг Suzuki Boulevard M50 и M109R: проекты — Brobobber',
    description: 'Тюнинг Suzuki Boulevard в мастерской Brobobber в Москве: проекты M50 и M109R с фото. Покраска и аэрография, пневмоподвеска, заднее колесо 300 мм, свой выхлоп и электроника.',
  },
  'suzuki-boulevard-m50': {
    title: 'Suzuki Boulevard M50: чёрный боббер для дальних поездок — Brobobber',
    description: 'Чёрный боббер на базе Suzuki Boulevard M50, работали почти 8 месяцев: аэрография, состаренные кожаные сумки, видеорегистраторы, GPS-метки и датчики слепых зон. Фото проекта.',
  },
  'suzuki-boulevard-m109r': {
    title: 'Suzuki Boulevard M109R с задним колесом 300 мм — Brobobber',
    description: 'Кастом Suzuki Boulevard M109R: заднее колесо 300 мм, пневмоподвеска, выхлоп BROBOBBER, фара Ducati Diavel, пластик из США, зеркала Rizoma и полная покраска. Фото проекта.',
  },
  'triumph-bonneville': {
    title: 'Кастом Triumph Bonneville Bobber и T100: проекты — Brobobber',
    description: 'Тюнинг Triumph Bonneville в мастерской Brobobber в Москве: проекты на Bobber и T100 с фото. Свой выхлоп или ZARD, прошивка на стенде, сиденья, покраска, свет Motogadget и Rizoma.',
  },
  'triumph-bonneville-bobber': {
    title: 'Triumph Bonneville Bobber Black: кастом с фото — Brobobber',
    description: 'Кастом Triumph Bonneville Bobber Black: выхлоп BROBOBBER, короткие крылья, сиденье с подогревом, прямой руль с поворотниками Motogadget, чёрные глянцевые диски, дуги Triumph.',
  },
  'triumph-bonneville-t100': {
    title: 'Triumph Bonneville T100 в стиле боббер — Brobobber',
    description: 'Боббер на базе Triumph Bonneville T100: выхлоп BROBOBBER, короткие крылья, перешитое сиденье с подогревом, чёрный инжектор и диски, защита радиатора и картера. Фото проекта.',
  },
  'triumph-neo-cafe': {
    title: 'Triumph Neo Cafe: кафе-рейсер из Bonneville T100 — Brobobber',
    description: 'Кафе-рейсер из Triumph Bonneville T100 2014 года: от донора остались двигатель, рама и бензобак. Новая геометрия рамы, выхлоп BROBOBBER, приборная панель T&T, зеркала Motogadget.',
  },
  'triumph-bobber-total-black': {
    title: 'Triumph Bonneville Bobber Total Black: чёрный кастом — Brobobber',
    description: 'Полностью чёрный Triumph Bonneville Bobber: выхлоп ZARD с керамическим покрытием, сиденье в алькантаре, короткие крылья, круговой видеорегистратор, прошивка на стенде.',
  },
  kastomizaciya: {
    title: 'Кастомизация мотоциклов в Москве — мастерская Brobobber',
    description: 'Кастомизация мотоциклов под владельца: дизайн-проект, обвес, посадка, свет, выхлоп, покраска и аэрография. Есть примеры работ с фото. Пришлите модель и идею, посчитаем стоимость.',
  },
}
