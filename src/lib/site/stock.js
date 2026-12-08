// Motorcycles for sale (page /v-nalichii, client edits V1.0 and 2.0).
// To update the page: change `status` to 'sold' (with `sold`, the final price) when a bike is sold,
// to 'hidden' to take it off the site, or add a new object for a new one.
// `kind`: 'new' — a new build of the workshop (one year of warranty); 'commission' — a bike the
//   workshop built for a client, now sold on commission; 'used' — a used bike sold through the workshop.
// `place`: 'workshop' — it stands in the workshop and can be seen; 'owner' — it is with its owner;
//   'ask' — not known yet, the master says where it is.
// Sold bikes with an unknown final price keep `price: 0` and an empty `date`: the card then shows neither.
// `post` is the Telegram post id with the full listing, `ad` the listing on Avito. Prices are from the
// latest post about the bike; the list matches the channel's selection of 3 December 2026.

/** @typedef {{ slug: string, name: string, kind: 'new' | 'commission' | 'used', status: 'sale' | 'sold' | 'hidden', place: 'workshop' | 'owner' | 'ask',
 *  year: number, km: number, kmNote?: string, price: number, sold?: number, date: string, photos: string[], text: string, works: string[], post?: number, ad?: string }} StockBike */

/** @type {StockBike[]} */
export const stock = [
  {
    slug: 'harley-davidson-forty-eight-nardo-gray', name: 'Harley-Davidson Sportster Forty-Eight Nardo Gray', kind: 'new', status: 'sale', place: 'workshop',
    year: 2015, km: 0, kmNote: 'до 100', price: 1490000, date: '2026-12-08',
    photos: ['/images/photos/48nardogray/20', '/images/photos/48nardogray/18', '/images/photos/48nardogray/21', '/images/photos/48nardogray/22', '/images/photos/48nardogray/19', '/images/photos/48nardogray/03'],
    text: 'Один владелец по ПТС. Мотоцикл разобрали полностью и собрали заново, после сборки он проехал меньше 100 км. Инжектор, 70 л. с., до сотни за 5,5 с, максимальная 180 км/ч, расход 5–7 л на 100 км, бак 12 л, снаряжённая масса 220 кг. Юридически чистый, поможем поставить на учёт, довезём мотоэвакуатором или отправим ТК по России. Тест-драйв бесплатно, по записи.',
    works: ['Разборка и покраска рамы, мотора, дисков, вилки и ещё больше 50 деталей', 'Бак в цвете Nardo Gray, кастомный лючок', 'Прямой руль, ЧПУ-грипсы, кастомные зеркала', 'LED-фара и LED-поворотники, боковая рамка номера с подсветкой', 'Выхлоп Vance & Hines Shortshots с флейтами', 'Кастомные крылья, выносы подножек, сиденье-боббер на пружинах', 'Перебрана вилка, новые амортизаторы, перенесена приборная панель', 'Новые свечи, масла, фильтры и АКБ'],
  },
  {
    slug: 'harley-davidson-sportster-1200-white', name: 'Harley-Davidson Sportster 1200 White', kind: 'new', status: 'sale', place: 'workshop',
    year: 2015, km: 0, kmNote: 'до 100', price: 0, date: '2026-12-08',
    photos: ['/images/photos/48white/20', '/images/photos/48white/01', '/images/photos/48white/21', '/images/photos/48white/07', '/images/photos/48white/08', '/images/photos/48white/02'],
    text: 'Один владелец по ПТС, после полной пересборки проехал меньше 100 км. Обслужен и готов к сезону. Инжектор, 70 л. с., до сотни за 5,5 с, максимальная 180 км/ч, расход 5–7 л на 100 км, снаряжённая масса 220 кг.',
    works: ['Разборка и покраска рамы, мотора, дисков, вилки и ещё больше 50 деталей', 'Бак в молочном цвете Harley-Davidson, кастомный лючок', 'Прямой руль, ЧПУ-грипсы, кастомные зеркала', 'LED-фара и LED-поворотники, боковая рамка номера с подсветкой', 'Выхлоп Vance & Hines Shortshot с флейтами', 'Кастомные крылья, выносы подножек, сиденье-боббер на пружинах', 'Новая резина с индивидуальным дизайном', 'Перебрана вилка, новые амортизаторы, перенесена приборная панель', 'Новые свечи, масло, фильтры и АКБ'],
  },
  {
    slug: 'triumph-bonneville-t100-scrambler', name: 'Triumph Bonneville T100 Scrambler', kind: 'commission', status: 'sale', place: 'workshop',
    year: 2015, km: 6500, price: 1400000, date: '2026-12-03', post: 357, ad: 'https://www.avito.ru/moskovskaya_oblast_troitsk/mototsikly_i_mototehnika/triumph_bonneville_2015_6_500_km_7862775502',
    photos: ['/images/photos/stock/t100-scrambler-01', '/images/photos/stock/t100-scrambler-02', '/images/photos/stock/t100-scrambler-03', '/images/photos/stock/t100-scrambler-04', '/images/photos/stock/t100-scrambler-05', '/images/photos/stock/t100-scrambler-06', '/images/photos/stock/t100-scrambler-07', '/images/photos/stock/t100-scrambler-08'],
    text: 'Кастом BROBOBBER после полной реставрации, собран на дорогих фирменных комплектующих.',
    works: ['Поворотники MotoGadget', 'Выхлоп SuperTrapp', 'Фара Baja Designs LP6', 'Слайдеры, крышка цепи и кронштейн замка LSL', 'Сиденье SEKO, резина Shinko, цепь DiD Gold'],
  },
  {
    slug: 'triumph-bonneville-bobber', name: 'Triumph Bonneville Bobber Black', kind: 'commission', status: 'sale', place: 'workshop',
    year: 2019, km: 21000, price: 1800000, date: '2026-12-03', post: 500, ad: 'https://www.avito.ru/moskva/mototsikly_i_mototehnika/triumph_bonneville_bobber_2019_21_000_km_8144243618',
    photos: ['/images/photos/stock/triumph-bobber-01', '/images/photos/stock/triumph-bobber-02', '/images/photos/stock/triumph-bobber-03', '/images/photos/stock/triumph-bobber-04', '/images/photos/stock/triumph-bobber-05', '/images/photos/stock/triumph-bobber-06', '/images/photos/stock/triumph-bobber-07', '/images/photos/stock/triumph-bobber-08'],
    text: 'Мотоцикл клиента, проект 2025 года в исполнении Black Edition. Сезонное ТО пройдено, вложений не требует.',
    works: ['Передние поворотники Motogadget', 'Задние поворотники Rizoma со стоп-сигналом', 'Сезонное ТО'],
  },
  {
    slug: 'harley-davidson-sportster-1200', name: 'Harley-Davidson Sportster 1200', kind: 'commission', status: 'sale', place: 'workshop',
    year: 2019, km: 0, price: 1350000, date: '2026-12-03', post: 561,
    photos: ['/images/photos/stock/sportster-1200-01', '/images/photos/stock/sportster-1200-02', '/images/photos/stock/sportster-1200-03', '/images/photos/stock/sportster-1200-04'],
    text: 'Мотоцикл клиента, весной прошёл у нас доработки, полное ТО и детейлинг: состояние знаем лично.',
    works: ['Покраска бака, боковых крышек и накладок рамы', 'Руль, грипсы, белобокая резина', 'Поворотники по кругу, перемотка проводки', 'Полное ТО и детейлинг'],
  },
  {
    slug: 'harley-davidson-heritage-114', name: 'Harley-Davidson Heritage Classic 114', kind: 'commission', status: 'sale', place: 'owner',
    year: 2019, km: 12400, price: 1700000, date: '2026-12-03', post: 524, ad: 'https://www.avito.ru/moskovskaya_oblast_voskresenskoe/mototsikly_i_mototehnika/harley-davidson_heritage_classic_2019_12_400_km_8176066568',
    photos: ['/images/photos/stock/heritage-114-01', '/images/photos/stock/heritage-114-02', '/images/photos/stock/heritage-114-03', '/images/photos/stock/heritage-114-04', '/images/photos/stock/heritage-114-05'],
    text: 'Законченный кастом BROBOBBER на 114-м моторе из коллекции нашего клиента: сел и поехал.',
    works: ['Диски, фара и обтекатель H.D. Fat Bob', 'Заднее крыло и подрамник собственного изготовления', 'Сиденье с подогревом, индивидуальный пошив', 'Поворотники Rizoma, выхлоп и руль Z-bar DC&CS', 'Цвет серый матовый AMG, резина Metzeler Marathon Ultra'],
  },
  {
    slug: 'harley-davidson-sportster-zillers', name: 'Harley-Davidson Sportster 1200 — Zillers Garage', kind: 'used', status: 'sale', place: 'workshop',
    year: 2001, km: 5500, price: 0, date: '2026-12-03', post: 527, ad: 'https://www.avito.ru/moskovskaya_oblast_troitsk/mototsikly_i_mototehnika/harley-davidson_sportster_1200_2001_5_500_km_8310510737',
    photos: ['/images/photos/stock/zillers-01', '/images/photos/stock/zillers-02', '/images/photos/stock/zillers-03', '/images/photos/stock/zillers-04', '/images/photos/stock/zillers-05', '/images/photos/stock/zillers-06', '/images/photos/stock/zillers-07', '/images/photos/stock/zillers-08'],
    text: 'Необычный кастом от Zillers Garage. К нам он попал случайно и сразу понравился.',
    works: [],
  },
  {
    slug: 'yamaha-xv1900', name: 'Yamaha Raider 1900', kind: 'used', status: 'sale', place: 'workshop',
    year: 2009, km: 34000, price: 750000, date: '2026-12-03', post: 596, ad: 'https://www.avito.ru/moskva/mototsikly_i_mototehnika/yamaha_xv_1900_2009_34_000_km_8240683543',
    photos: ['/images/photos/stock/yamaha-xv1900-01', '/images/photos/stock/yamaha-xv1900-02', '/images/photos/stock/yamaha-xv1900-03', '/images/photos/stock/yamaha-xv1900-04', '/images/photos/stock/yamaha-xv1900-05', '/images/photos/stock/yamaha-xv1900-06', '/images/photos/stock/yamaha-xv1900-07', '/images/photos/stock/yamaha-xv1900-08'],
    text: 'Стоковый мотоцикл, хорошая база для кастома. Можно взять как есть или построить на нём проект у нас: тогда сделаем хорошую цену на работы.',
    works: [],
  },
  {
    slug: 'harley-davidson-sportster-forty-eight-2012', name: 'Harley-Davidson Sportster 1200 Forty-Eight', kind: 'used', status: 'sale', place: 'ask',
    year: 2012, km: 18500, price: 0, date: '2026-12-08', ad: 'https://www.avito.ru/moskovskaya_oblast_voskresenskoe/mototsikly_i_mototehnika/harley-davidson_sportster_1200_2012_18_500_km_8471041319',
    photos: ['/images/photos/stock/forty-eight-2012-01', '/images/photos/stock/forty-eight-2012-02', '/images/photos/stock/forty-eight-2012-03', '/images/photos/stock/forty-eight-2012-04', '/images/photos/stock/forty-eight-2012-05', '/images/photos/stock/forty-eight-2012-06', '/images/photos/stock/forty-eight-2012-07', '/images/photos/stock/forty-eight-2012-08'],
    text: '', works: [],
  },
  {
    slug: 'harley-davidson-sportster-1200-abs-2014', name: 'Harley-Davidson Sportster 1200 ABS', kind: 'used', status: 'sale', place: 'ask',
    year: 2014, km: 33000, price: 0, date: '2026-12-08', ad: 'https://www.avito.ru/moskovskaya_oblast_voskresenskoe/mototsikly_i_mototehnika/harley-davidson_sportster_1200_2014_33000_km_8252833166',
    photos: ['/images/photos/stock/sportster-abs-2014-01', '/images/photos/stock/sportster-abs-2014-02', '/images/photos/stock/sportster-abs-2014-03', '/images/photos/stock/sportster-abs-2014-04', '/images/photos/stock/sportster-abs-2014-05', '/images/photos/stock/sportster-abs-2014-06', '/images/photos/stock/sportster-abs-2014-07'],
    text: '', works: [],
  },
  {
    slug: 'harley-davidson-sportster-1200-2017', name: 'Harley-Davidson Sportster 1200', kind: 'used', status: 'sale', place: 'ask',
    year: 2017, km: 15700, price: 0, date: '2026-12-08', ad: 'https://www.avito.ru/moskovskaya_oblast_voskresenskoe/mototsikly_i_mototehnika/harley-davidson_sportster_1200_2017_15700_km_7888518127',
    photos: ['/images/photos/stock/sportster-2017-01', '/images/photos/stock/sportster-2017-02', '/images/photos/stock/sportster-2017-03', '/images/photos/stock/sportster-2017-04', '/images/photos/stock/sportster-2017-05', '/images/photos/stock/sportster-2017-06', '/images/photos/stock/sportster-2017-07', '/images/photos/stock/sportster-2017-08'],
    text: '', works: [],
  },
  {
    slug: 'suzuki-boulevard-c90', name: 'Suzuki Boulevard C90', kind: 'used', status: 'sale', place: 'ask',
    year: 2016, km: 32600, price: 0, date: '2026-12-08', ad: 'https://www.avito.ru/moskovskaya_oblast_voskresenskoe/mototsikly_i_mototehnika/suzuki_boulevard_c90_2016_32_600_km_8431715130',
    photos: ['/images/photos/stock/suzuki-c90-01', '/images/photos/stock/suzuki-c90-02', '/images/photos/stock/suzuki-c90-03', '/images/photos/stock/suzuki-c90-04', '/images/photos/stock/suzuki-c90-05', '/images/photos/stock/suzuki-c90-06', '/images/photos/stock/suzuki-c90-07', '/images/photos/stock/suzuki-c90-08'],
    text: '', works: [],
  },
  {
    slug: 'ktm-390-adventure', name: 'KTM 390 Adventure', kind: 'used', status: 'sold', place: 'ask',
    year: 2022, km: 28000, price: 0, date: '',
    photos: ['/images/photos/stock/ktm-390-01', '/images/photos/stock/ktm-390-02', '/images/photos/stock/ktm-390-03', '/images/photos/stock/ktm-390-04', '/images/photos/stock/ktm-390-05', '/images/photos/stock/ktm-390-06', '/images/photos/stock/ktm-390-07'],
    text: '', works: [],
  },
  {
    slug: 'husqvarna-fe-450', name: 'Husqvarna FE 450', kind: 'used', status: 'sold', place: 'ask',
    year: 2019, km: 2000, price: 0, date: '',
    photos: ['/images/photos/stock/husqvarna-fe450-01', '/images/photos/stock/husqvarna-fe450-02', '/images/photos/stock/husqvarna-fe450-03', '/images/photos/stock/husqvarna-fe450-04', '/images/photos/stock/husqvarna-fe450-05', '/images/photos/stock/husqvarna-fe450-06'],
    text: '', works: [],
  },
  {
    slug: 'indian-scout-bobber', name: 'Indian Scout Bobber ABS', kind: 'used', status: 'hidden', place: 'workshop',
    year: 2021, km: 7000, price: 2000000, date: '2026-06-14', post: 488,
    photos: ['/images/photos/stock/indian-scout-01', '/images/photos/stock/indian-scout-02', '/images/photos/stock/indian-scout-03', '/images/photos/stock/indian-scout-04'],
    text: 'Низкий, лаконичный, Full Black без хрома. Обслужен и готов к сезону.',
    works: ['Сиденье и подрамник в стиле Triumph Bobber', 'Прямой руль, поворотники MotoGadget в руле', 'Прямоточный выхлоп', 'Кожа с тиснением: седло, ручки, подножки'],
  },
]

/** Bikes from the same selection that have no photos yet: shown as a plain list with their
 *  Avito listings, as { name, year, km, ad }. Move one into `stock` once its photos arrive. */
/** @type {{ name: string, year: number, km: number, ad: string }[]} */
export const stockAds = []

/** The three kinds, as the client named them, with what each means for the warranty. */
export const stockKinds = {
  new: { name: 'Новый проект мастерской', short: 'Новые проекты', warranty: 'Гарантия мастерской — 1 год' },
  commission: { name: 'Проект клиента · комиссия', short: 'Комиссия', warranty: 'Гарантия — по условиям сделки, уточняйте у мастера' },
  used: { name: 'Б/у на реализации', short: 'Б/у', warranty: 'Продаётся в текущем состоянии, без гарантии мастерской' },
}

/** Where the bike is now: can it be seen in the workshop? */
export const stockPlaces = {
  workshop: { name: 'В мастерской', note: 'Можно приехать и посмотреть' },
  owner: { name: 'У владельца', note: 'Показ по договорённости' },
  ask: { name: 'Где посмотреть', note: 'уточните у мастера' },
}
