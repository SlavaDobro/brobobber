// Motorcycles for sale (page /v-nalichii, client edits V1.0 and 2.0).
// To update the page: change `status` to 'sold' (with `sold`, the final price) when a bike is sold,
// to 'hidden' to take it off the site, or add a new object for a new one.
// `kind`: 'new' — a new build of the workshop (one year of warranty); 'commission' — a bike the
//   workshop built for a client, now sold on commission; 'used' — a used bike sold through the workshop.
// `place`: 'workshop' — it stands in the workshop and can be seen; 'owner' — it is with its owner.
// `post` is the Telegram post id with the full listing, `ad` the listing on Avito. Prices are from the
// latest post about the bike; the list matches the channel's selection of 3 December 2026.

/** @typedef {{ slug: string, name: string, kind: 'new' | 'commission' | 'used', status: 'sale' | 'sold' | 'hidden', place: 'workshop' | 'owner',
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
    photos: ['/images/photos/stock/t100-scrambler-01', '/images/photos/stock/t100-scrambler-02', '/images/photos/stock/t100-scrambler-03', '/images/photos/stock/t100-scrambler-04', '/images/photos/stock/t100-scrambler-05'],
    text: 'Кастом BROBOBBER после полной реставрации, собран на дорогих фирменных комплектующих.',
    works: ['Поворотники MotoGadget', 'Выхлоп SuperTrapp', 'Фара Baja Designs LP6', 'Слайдеры, крышка цепи и кронштейн замка LSL', 'Сиденье SEKO, резина Shinko, цепь DiD Gold'],
  },
  {
    slug: 'triumph-bonneville-bobber', name: 'Triumph Bonneville Bobber Black', kind: 'commission', status: 'sale', place: 'workshop',
    year: 2019, km: 21000, price: 1800000, date: '2026-12-03', post: 500, ad: 'https://www.avito.ru/moskva/mototsikly_i_mototehnika/triumph_bonneville_bobber_2019_21_000_km_8144243618',
    photos: ['/images/photos/stock/triumph-bobber-01', '/images/photos/stock/triumph-bobber-02', '/images/photos/stock/triumph-bobber-03', '/images/photos/stock/triumph-bobber-04'],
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
    photos: ['/images/photos/stock/heritage-114-01', '/images/photos/stock/heritage-114-02'],
    text: 'Законченный кастом BROBOBBER на 114-м моторе из коллекции нашего клиента: сел и поехал.',
    works: ['Диски, фара и обтекатель H.D. Fat Bob', 'Заднее крыло и подрамник собственного изготовления', 'Сиденье с подогревом, индивидуальный пошив', 'Поворотники Rizoma, выхлоп и руль Z-bar DC&CS', 'Цвет серый матовый AMG, резина Metzeler Marathon Ultra'],
  },
  {
    slug: 'harley-davidson-sportster-zillers', name: 'Harley-Davidson Sportster 1200 — Zillers Garage', kind: 'used', status: 'sale', place: 'workshop',
    year: 2001, km: 5500, price: 0, date: '2026-12-03', post: 527, ad: 'https://www.avito.ru/moskovskaya_oblast_troitsk/mototsikly_i_mototehnika/harley-davidson_sportster_1200_2001_5_500_km_8310510737',
    photos: ['/images/photos/stock/zillers-01', '/images/photos/stock/zillers-02', '/images/photos/stock/zillers-03', '/images/photos/stock/zillers-04'],
    text: 'Необычный кастом от Zillers Garage. К нам он попал случайно и сразу понравился.',
    works: [],
  },
  {
    slug: 'yamaha-xv1900', name: 'Yamaha Raider 1900', kind: 'used', status: 'sale', place: 'workshop',
    year: 2009, km: 34000, price: 750000, date: '2026-12-03', post: 596, ad: 'https://www.avito.ru/moskva/mototsikly_i_mototehnika/yamaha_xv_1900_2009_34_000_km_8240683543',
    photos: ['/images/photos/stock/raider-01', '/images/photos/stock/raider-02', '/images/photos/stock/raider-03', '/images/photos/stock/yamaha-xv1900-01', '/images/photos/stock/yamaha-xv1900-02'],
    text: 'Стоковый мотоцикл, хорошая база для кастома. Можно взять как есть или построить на нём проект у нас: тогда сделаем хорошую цену на работы.',
    works: [],
  },
  {
    slug: 'indian-scout-bobber', name: 'Indian Scout Bobber ABS', kind: 'used', status: 'hidden', place: 'workshop',
    year: 2021, km: 7000, price: 2000000, date: '2026-06-14', post: 488,
    photos: ['/images/photos/stock/indian-scout-01', '/images/photos/stock/indian-scout-02', '/images/photos/stock/indian-scout-03', '/images/photos/stock/indian-scout-04'],
    text: 'Низкий, лаконичный, Full Black без хрома. Обслужен и готов к сезону.',
    works: ['Сиденье и подрамник в стиле Triumph Bobber', 'Прямой руль, поворотники MotoGadget в руле', 'Прямоточный выхлоп', 'Кожа с тиснением: седло, ручки, подножки'],
  },
]

/** Bikes from the same selection that have no photos or price on the channel: shown as a list
 *  with their Avito listings. Move one into `stock` once its photos arrive. */
export const stockAds = [
  { name: 'Harley-Davidson Sportster 1200 Forty-Eight', year: 2012, km: 18500, ad: 'https://www.avito.ru/moskovskaya_oblast_voskresenskoe/mototsikly_i_mototehnika/harley-davidson_sportster_1200_2012_18_500_km_8471041319' },
  { name: 'Harley-Davidson Sportster 1200 ABS', year: 2014, km: 33000, ad: 'https://www.avito.ru/moskovskaya_oblast_voskresenskoe/mototsikly_i_mototehnika/harley-davidson_sportster_1200_2014_33000_km_8252833166' },
  { name: 'KTM 390 Adventure', year: 2022, km: 28000, ad: 'https://www.avito.ru/moskva/mototsikly_i_mototehnika/ktm_390_adventure_2022_28_000_km_8112141881' },
  { name: 'Suzuki Boulevard C90', year: 2016, km: 32600, ad: 'https://www.avito.ru/moskovskaya_oblast_voskresenskoe/mototsikly_i_mototehnika/suzuki_boulevard_c90_2016_32_600_km_8431715130' },
  { name: 'Husqvarna FE 450', year: 2019, km: 2000, ad: 'https://www.avito.ru/moskovskaya_oblast_voskresenskoe/mototsikly_i_mototehnika/husqvarna_fe_450_2019_2_000_km_8326635904' },
]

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
}
