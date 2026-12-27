// Site content. Texts come from the client's old site (brobobber.moscow) and Telegram channel;
// where the old site had no text, the copy is a plain description of the service, without promises.
import { base } from '$app/paths'
import projectsData from './projects.json'
import photoWidths from './photo-widths.json'

export const contacts = {
  phones: [
    { name: 'Алексей', phone: '+7 925 485-26-61', href: 'tel:+79254852661', telegram: 'BorisovAlexey_BROBOBBER' },
  ],
  email: 'brobobber@mail.ru',
  channel: { name: 'Telegram-канал', href: 'https://t.me/BROBOBBERru', handle: '@BROBOBBERru' },
  address: 'Москва, поселение Филимонковское, посёлок Марьино, Кнутовская улица, 14',
  addressShort: 'Москва, Марьино, Кнутовская, 14',
  postal: '108815',
  // Working hours (client edits 2.0): weekdays 9–18, weekends only by appointment.
  hours: 'Пн–Пт 9:00–18:00, в выходные — по договорённости',
  hoursShort: 'Пн–Пт 9:00–18:00',
  visit: 'Приезд лучше заранее согласовать по телефону',
  // The legal entity, shown in the footer and on the contacts page.
  legal: 'ИП Борисов Алексей Петрович, ИНН 775133554868',
  requisites: [
    ['Получатель', 'ИП Борисов Алексей Петрович'],
    ['ИНН', '775133554868'],
    ['Адрес', 'г. Москва, ул. Берёзовая, д. 5, корп. 2, оф. 10'],
    ['Расчётный счёт', '40802810716320001350'],
    ['Банк', 'АО «АЛЬФА-БАНК»'],
    ['БИК', '044525593'],
    ['Корр. счёт', '30101810200000000593'],
  ],
}
export const mapLinks = {
  // The workshop's own place on Yandex Maps; every address on the site links here.
  yandex: 'https://yandex.com/maps/-/CXg5V81-',
  // Reviews of the workshop on Yandex Maps: 5.0 from 92 ratings (December 2026).
  reviews: 'https://yandex.ru/maps/org/brobobber/125333367535/reviews/',
  google: 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(contacts.address),
  dgis: 'https://2gis.ru/moscow/search/' + encodeURIComponent(contacts.address),
  widget: 'https://yandex.ru/map-widget/v1/?z=15&text=' + encodeURIComponent(`${contacts.postal}, ${contacts.address}`),
}

/** New Year garland and snow, 1 December – 14 January. In WordPress: Brobobber → «Новый год». */
export const newYear = true

export const nav = [
  { href: '/o-nas', label: 'О нас' },
  { href: '/uslugi', label: 'Услуги', menu: 'services' },
  { href: '/motocikly', label: 'Мотоциклы', menu: 'styles' },
  { href: '/v-nalichii', label: 'В продаже' },
  { href: '/proekty', label: 'Наши проекты' },
  { href: '/process', label: 'Процесс' },
  { href: '/kontakty', label: 'Контакты' },
]

/** @typedef {{ slug: string, name: string, short: string, lead: string, points: string[], photo: string, spot?: [number, number, number, number, 't' | 'b' | 'l' | 'r'], pin?: string, projects?: string[], video?: string, clipHeading?: string, gallery?: string[], note?: string, phones?: { name: string, phone: string, href: string }[] }} Service */
/** `spot`: [dot x, dot y, line end x, line end y, side] in percent of the Sportster photo
 *  (/images/photos/poster/sportster-48: the workshop's own Sportster Forty Eight in Nardo grey,
 *  photographed in the showroom; original in .local/v2/attached/37.jpg). The label sits on that
 *  side of the line end: t above, b below, l to the left, r to the right. `pin` is its short name. */
/** @type {Service[]} */
export const services = [
  { slug: 'kastomizaciya', name: 'Кастомизация', short: 'Собираем мотоцикл под владельца, начиная с эскиза.',
    lead: 'Собираем мотоцикл под конкретного владельца: меняем посадку, обвес, свет, выхлоп и покраску так, чтобы байк выглядел как одно целое.',
    points: ['Консультации и дизайн-проект: выбираем концепцию и решаем, что дорабатывать', 'Замена элементов кузова, изготовление обвеса под проект', 'Аэрография и графика: рисунки и логотипы на поверхности мотоцикла'],
    photo: '/images/photos/v-rod/03', spot: [24, 53, 16, 32, 't'], pin: 'Кастомизация', projects: ['harley-davidson-v-rod', 'bmw-k100', 'harley-davidson-scrambler'] },
  { slug: 'tyuning', name: 'Тюнинг мотоциклов', short: 'Кастомные детали, покраска, тормоза и звук.',
    lead: 'Делаем и ставим кастомные детали, готовим и красим их, дорабатываем тормоза и звук выхлопа.',
    points: ['Изготовление и установка кастомных деталей: выхлопные системы, сиденья, ручки', 'Подготовка деталей: снятие хрома химическим способом, пескоструйная обработка, аквабластинг', 'Покраска деталей разными типами красок: порошковая, акриловая, термостойкая', 'Тюнинг тормозной системы', 'Звуковая модернизация: выхлопные системы и глушители'],
    photo: '/images/photos/rocket/04', spot: [40, 75, 38, 88, 'b'], pin: 'Тюнинг и выхлоп', video: 'tg-493-1', projects: ['triumph-rocket-3r', 'yamaha-v-max-1700', 'harley-davidson-sportster-883'] },
  { slug: 'obsluzhivanie', name: 'Обслуживание и ремонт', short: 'ТО, диагностика, ремонт двигателя и вилки.',
    lead: 'Плановое ТО и ремонт, в том числе капитальный ремонт двигателя.',
    points: ['Плановое техническое обслуживание', 'Полная диагностика мотоцикла', 'Капитальный ремонт двигателя', 'Переборка вилки', 'Ультразвуковая чистка топливной системы', 'Шиномонтаж'],
    photo: '/images/photos/home/16', spot: [72, 52, 90, 36, 't'], pin: 'Обслуживание и ремонт' },
  { slug: 'proshivka-ebu', name: 'Прошивка ЭБУ двигателя', short: 'Настройка двигателя под мощность и отклик.',
    lead: 'Настраиваем двигатель под установленные детали: выхлоп, фильтр и карту впрыска, чтобы мотор работал ровно и отдавал мощность.',
    points: ['Настройка двигателя под большую мощность и лучшую отдачу', 'Установка спортивных компонентов: воздушные фильтры, карты управления'],
    photo: '/images/photos/tg-453/02', spot: [53, 58, 58, 88, 'b'], pin: 'Прошивка ЭБУ', projects: ['yamaha-v-max-1700'] },
  { slug: 'sideniya', name: 'Создание и модификация сидений', short: 'Индивидуальный пошив под посадку и стиль.',
    lead: 'Шьём сиденья под рост, посадку и стиль мотоцикла, в том числе пассажирские и складные.',
    points: ['Индивидуальная форма сиденья', 'Перетяжка премиальными материалами', 'Пассажирские и складные варианты', 'Подогрев сиденья'],
    photo: '/images/photos/tg-350/01', spot: [36, 48.5, 33, 25, 't'], pin: 'Сиденья', video: 'tg-559-1', gallery: ['/images/photos/tg-350/02', '/images/photos/tg-350/03', '/images/photos/tg-541/01', '/images/photos/tg-591/02'], projects: ['harley-davidson-v-rod', 'triumph-rocket-3r'] },
  { slug: 'nakladki-na-bak', name: 'Накладки на бак Harley-Davidson', short: 'Металлические накладки с гравировкой.',
    lead: 'Делаем накладки на бак Harley-Davidson: форма, металл и гравировка под ваш мотоцикл.',
    points: ['Изготовление по форме бака', 'Гравировка надписи или рисунка', 'Установка без доработки бака'],
    photo: '/images/photos/tg-384/01', spot: [53, 43, 48, 16, 't'], pin: 'Накладки на бак', video: 'tg-384-1', gallery: ['/images/photos/tg-384/02', '/images/photos/tg-384/03', '/images/photos/tg-384/04', '/images/photos/home/26'] },
  { slug: 'elektronika', name: 'Электроника и освещение', short: 'LED-оптика, сигнализация, проводка.',
    lead: 'Ставим современный свет и электронику и аккуратно переделываем проводку под новые детали.',
    points: ['Установка LED-оптики и светового оборудования', 'Модернизация электроники: сигнализация, GPS-навигация', 'Приборные панели и поворотники', 'Прокладка и обновление проводки'],
    photo: '/images/photos/bmvk100/04', spot: [69, 38, 80, 18, 't'], pin: 'Электроника и свет', projects: ['bmw-k100', 'harley-davidson-48-nardo-gray'] },
  { slug: 'nadpisi-na-shinah', name: 'Нанесение букв на шины', short: 'Надписи на боковине шины вашего мотоцикла.',
    lead: 'Наносим надписи на боковину шины: шрифт, цвет и расположение согласуем заранее.',
    points: ['Подбор шрифта и цвета', 'Нанесение на установленную шину', 'Подходит для дорожных и кастомных шин'],
    photo: '/images/photos/tg-453/01', spot: [17, 74, 12, 88, 'b'], pin: 'Надписи на шинах' },
  { slug: 'deteyling', name: 'Детейлинг', short: 'Чистка, полировка, удаление мелких царапин.',
    lead: 'Моем, чистим, полируем и убираем мелкие царапины.',
    points: ['Мойка и чистка труднодоступных мест', 'Полировка лакокрасочного покрытия', 'Удаление мелких царапин'],
    photo: '/images/photos/tg-464/03', spot: [83, 70, 80, 88, 'b'], pin: 'Детейлинг' },
  { slug: 'konsultacii', name: 'Консультации по стилю', short: 'Помощь с концепцией, цветом и деталями.',
    lead: 'Поможем определиться со стилем, цветом и деталями, даже если мотоцикла ещё нет.',
    points: ['Помощь в выборе аксессуаров, цвета и стиля', 'Разработка концепции стиля для личного мотоцикла', 'Подбор мотоцикла-донора под задуманный проект'],
    photo: '/images/photos/home/25', spot: [62, 27, 62, 9, 't'], pin: 'Консультации по стилю' },
  { slug: 'kursy', name: 'Технические курсы и мастер-классы', short: 'Обслуживание и тюнинг своими руками.',
    lead: 'Курсы по обслуживанию и тюнингу мотоциклов для тех, кто хочет разбираться в своём байке.',
    points: ['Обслуживание мотоцикла своими руками', 'Основы тюнинга', 'Занятия в мастерской на реальной технике'],
    photo: '/images/photos/home/11' },
  { slug: 'dopolnitelnye', name: 'Дополнительные услуги', short: 'Возврат к стоку, подбор мотоцикла и другое.',
    lead: 'Работы, которые не попадают в другие разделы. Например, возвращаем мотоцикл к оригинальному состоянию с заменой тюнинговых деталей.',
    points: ['Возврат мотоцикла к оригинальному состоянию', 'Сопровождение покупки и подбор мотоцикла', 'Готовые перестроенные мотоциклы на продажу'],
    photo: '/images/photos/home/13' },
  { slug: 'motoevakuator', name: 'Мотоэвакуатор', short: 'Перевозка мотоцикла по Москве и в другие города.',
    lead: 'Перевезём мотоцикл после поломки, покупки или в мастерскую. Грузим и крепим так, чтобы байк доехал без царапин.',
    points: ['Помощь при поломке в дороге', 'Доставка в мастерскую и обратно', 'Перевозка после покупки', 'Перевозка в другой город'],
    photo: '/images/photos/evac/01', video: 'evac-1', gallery: ['/images/photos/evac/02', '/images/photos/evac/03', '/images/photos/evac/04', '/images/photos/evac/06', '/images/photos/evac/05'] },  { slug: 'arenda', name: 'Аренда мотоциклов для мероприятий', short: 'Кастомный мотоцикл для съёмки или мероприятия.',
    lead: 'Даём наши кастомные мотоциклы на мероприятия, фотосессии, рекламные и киносъёмки, в клипы. Привезём мотоцикл на площадку и будем рядом всю съёмку.',
    points: ['Мероприятия и презентации', 'Фото- и видеосъёмки, реклама', 'Кино и музыкальные клипы', 'Доставка мотоцикла на площадку', 'Сопровождение и помощь во время съёмки'],
    note: 'Недавно наш мотоцикл снялся в клипе певицы BEARWOLF. Расскажите, что снимаете и какая нужна картинка, и мы подберём мотоцикл под задачу.',
    phones: [{ name: 'Алексей', phone: '+7 925 485-26-61', href: 'tel:+79254852661' }, { name: 'Михаил', phone: '+7 926 147-51-67', href: 'tel:+79261475167' }],
    photo: '/images/photos/rent/02', video: 'rent-1', clipHeading: 'Мотоцикл в кадре' },
]

// The workshop has no projects of its own in these four styles: open-licence photos from
// Wikimedia Commons show the style, each with its author and licence on the page.
const styleCredits = {
  chopper: { author: 'Chris Phutully', page: 'https://commons.wikimedia.org/wiki/File:1941_Harley-Davidson_Knucklehead_%22Chopper%22_Custom_(2013_Racv_Motorclassica)_(10491974294).jpg', license: 'CC BY 2.0', licenseUrl: 'https://creativecommons.org/licenses/by/2.0/' },
  begger: { author: 'Lightburst', page: 'https://commons.wikimedia.org/wiki/File:2019_Harley-Davidson_CVO_Road_Glide_in_Red_Pepper_%26_Magnetic_Grey_With_Black_Hole.jpg', license: 'CC BY-SA 4.0', licenseUrl: 'https://creativecommons.org/licenses/by-sa/4.0/' },
  klab: { author: 'Maggi1109', page: 'https://commons.wikimedia.org/wiki/File:Harley_Davidson_FXRS.jpg', license: 'CC BY-SA 4.0', licenseUrl: 'https://creativecommons.org/licenses/by-sa/4.0/' },
  chikano: { author: 'CALChux', page: 'https://commons.wikimedia.org/wiki/File:2004_Harley-Davidson_Road_King_%E2%80%9CLa_Vida_Loca%E2%80%9D_(54381384690).jpg', license: 'CC BY 2.0', licenseUrl: 'https://creativecommons.org/licenses/by/2.0/' },
}

/** @typedef {{ slug: string, name: string, lead: string, traits: [string, string][], image: string, credit?: { author: string, page: string, license: string, licenseUrl: string } }} Style */
/** @type {Style[]} */
export const styles = [
  { slug: 'bobber', name: 'Боббер', lead: 'Всё лишнее срезано: короткие крылья, одиночное седло, толстые шины и низкая посадка.',
    traits: [['Посадка', 'Низкая, ноги впереди или по центру'], ['Рама', 'Стоковая или с хардтейлом'], ['Крылья', 'Укороченные, заднее над самой шиной'], ['Детали', 'Одиночное седло, минимум хрома']], image: '/images/photos/48nardogray/07' },
  { slug: 'chopper', name: 'Чоппер', lead: 'Длинная вилка с большим вылетом, высокий руль и узкое переднее колесо.',
    traits: [['Посадка', 'Откинутая, руки высоко'], ['Рама', 'Удлинённая, с увеличенным углом наклона'], ['Крылья', 'Минимальные или без переднего'], ['Детали', 'Ape-hanger руль, спинка, бак «капля»']], image: '/images/photos/styles/chopper', credit: styleCredits.chopper },
  { slug: 'kafe-reyser', name: 'Кафе-рейсер', lead: 'Длинный бак, короткое горбатое седло и низкий руль: посадка как на гоночном мотоцикле 60-х.',
    traits: [['Посадка', 'Спортивная, с наклоном вперёд'], ['Рама', 'Укороченный подрамник под одиночное седло'], ['Крылья', 'Короткие'], ['Детали', 'Клипоны, задние подножки, обтекатель фары']], image: '/images/photos/tg-89/02' },
  { slug: 'skrembler', name: 'Скрэмблер', lead: 'Универсальный городской мотоцикл: прямая высокая посадка и шины с внедорожным протектором. Пример — наш Triumph T100.',
    traits: [['Посадка', 'Прямая, высокая'], ['Рама', 'С защитой и увеличенным клиренсом'], ['Крылья', 'Короткие, приподнятые'], ['Детали', 'Внедорожный протектор, плоское седло, сетка на фаре']], image: '/images/photos/styles/skrembler' },
  { slug: 'begger', name: 'Бэггер', lead: 'Большой туринговый мотоцикл с кофрами, опущенными почти до земли, и обтекателем.',
    traits: [['Посадка', 'Комфортная туринговая'], ['Рама', 'Заниженная задняя часть'], ['Крылья', 'Длинные, переднее крыло под колесо 19–23"'], ['Детали', 'Кофры, обтекатель «батвинг», акустика']], image: '/images/photos/styles/begger', credit: styleCredits.begger },
  { slug: 'maskl', name: 'Маскл', lead: 'Мощный пауэр-круизер с очень широкой задней шиной и тяжёлыми формами. Сюда относятся V-Rod, V-Max, M109R.',
    traits: [['Посадка', 'Низкая, длинная база'], ['Колесо', 'Широкое заднее, 200–340 мм'], ['Крылья', 'Короткие, по форме колеса'], ['Детали', 'Драг-руль, мощный выхлоп, крупные радиаторы']], image: '/images/photos/vmax/04' },
  { slug: 'klab-stayl', name: 'Клаб-стайл', lead: 'Стиль американских мотоклубов: минималистичный обтекатель фары, тубулярный руль и длинноходная подвеска.',
    traits: [['Посадка', 'Прямая, агрессивная'], ['Рама', 'Стоковая, подвеска с увеличенным ходом'], ['Крылья', 'Короткое переднее, укороченное заднее'], ['Детали', 'Минималистичный обтекатель фары, тубулярный T-бар руль']], image: '/images/photos/styles/klab-stayl', credit: styleCredits.klab },
  { slug: 'chikano', name: 'Чикано', lead: 'Низкий и длинный мотоцикл с глубокой «конфетной» покраской, золотым пинстрайпом и белыми боковинами шин.',
    traits: [['Посадка', 'Низкая, вальяжная'], ['Рама', 'Заниженная'], ['Крылья', 'Широкие, длинные'], ['Детали', 'Candy-покраска, гравировка, хромированные спицы']], image: '/images/photos/styles/chikano', credit: styleCredits.chikano },
]

export const process = [
  { title: 'Первичная консультация', text: 'Знакомимся и обсуждаем идею: какой мотоцикл вы хотите, чего ждёте от проекта и есть ли у вас уже мотоцикл.' },
  { title: 'Обмен материалами', text: 'Вы присылаете фото и видео того, что нравится, мы показываем похожие работы и варианты решений.' },
  { title: 'Референсы и концепция', text: 'Подбираем картинки-примеры, обсуждаем стиль и решаем, каким будет проект на конкретной модели.' },
  { title: 'Подбор мотоцикла-донора', text: 'Большинство клиентов приходят без мотоцикла. Когда концепция понятна, ищем донора на рынке и выбираем по цене и состоянию. Или предлагаем мотоцикл из наличия.' },
  { title: 'Техзадание и расчёт стоимости', text: 'Когда мотоцикл выбран, ещё раз проходим по проекту: что меняем, что может сделать мастерская, что хотите вы. По итогам пишем техзадание и считаем все затраты.' },
  { title: 'Согласование и договор', text: 'Подписываем договор, в нём стоимость, сроки и условия.' },
  { title: 'Выполнение работ', text: 'Строим мотоцикл и присылаем фото и видео с каждого этапа. Если что-то нужно поменять, сначала согласуем с вами.' },
  { title: 'Контроль качества', text: 'Проверяем двигатель, тормоза, подвеску, электрику и всё, что поставили. Готовой работа считается только после этой проверки.', short: 'Контроль' },
  { title: 'Подготовка и передача', text: 'Мотоцикл моем и готовим к выдаче. Забрать его можно в мастерской, или мы привезём его на мотоэвакуаторе.', short: 'Выдача' },
  { title: 'Поддержка после', text: 'Год гарантии, если мотоцикл обслуживается у нас. Плановое ТО, подготовку к сезону и новые доработки делаем здесь же.', short: 'Сервис' },
]

export const faq = [
  { q: 'Сколько времени занимает кастомизация?', a: 'Когда запчасти на месте и техзадание составлено, комплексная кастомизация занимает от 1 до 2 месяцев.' },
  { q: 'Сколько стоит кастомизация?', a: 'Для расчёта нам нужны марка и модель мотоцикла, перечень и бренды тюнинга, фото желаемого результата и фото вашего мотоцикла. Если не знаете, что ответить, напишите нам: поможем разобраться.' },
  { q: 'Можно ли привезти свой мотоцикл?', a: 'Да. А если мотоцикла пока нет, поможем его выбрать.' },
  { q: 'Есть ли гарантия?', a: 'Да, год на работы и запчасти из мастерской, если мотоцикл обслуживается у нас и вовремя проходит ТО. Подробные условия на странице «Гарантия и сервис».' },
  { q: 'Можно ли менять проект по ходу работы?', a: 'Любые изменения можно внести на этапе согласования технического задания.' },
  { q: 'Работаете ли вы только с определёнными марками?', a: 'Нет. Строим и обслуживаем Harley-Davidson, Triumph, Yamaha, BMW, Indian, Royal Enfield и Benda.' },
  { q: 'Как оставить заявку?', a: 'Позвоните, напишите в Telegram или на почту либо заполните форму на сайте. Мы перезвоним.' },
]

// Real reviews from the workshop's page on Yandex Maps (mapLinks.reviews), word for word.
// `bike`: the motorcycle the review is about; `date`: when it was published.
export const reviews = [
  { author: 'Denis Antonik', bike: 'Harley-Davidson Street Glide', date: '2026-09-23', text: 'Отдетейлили ))) мой HD Street Glide на все 6 из 5!!! Приехал с аукциона в коцках, следах от скотча, немного ржавчины на хроме и царапины на крыле, все исправили на отлично!!! В таком виде байк был только когда его с завода вывозили ))) Я полностью доволен!!!' },
  { author: 'Эльнур Г.', bike: 'Harley-Davidson Sportster', date: '2026-06-06', text: 'Сделал у ребят полный кастом спортстера. Сделали быстро качественно. Под ключ. Отдельное спасибо Лехе и Мише. Респект мужики' },
  { author: 'Виталий Хочин', bike: 'Yamaha V-Max 1200', date: '2025-08-12', text: 'Первый раз подняли с колен и сделали конфету визуально и технически из Вмакс 1200. Спустя время грамотно подготовили тдм 850 на дальняк в Крым. Услуги эвакуатора весьма демократичны! В целом товарищи грамотные, хотелки владельца учитывают!' },
  { author: 'Александр Кадетов', bike: 'Harley-Davidson Sportster', date: '2024-05-13', text: 'Обратился к парням с запросом на кастом HD Sportster с сопровождением от подбора до готового результата "под ключ". В процессе подбора отсмотрели несколько вариантов, по каждому дали своё мнение с фото имевшихся дефектов. С удовольствием откатал прошлый сезон, а перед началом этого привёз на ТО и дополнительные работы. Установили дуги и поменяли выхлоп.' },
  { author: 'Андрей Ж.', bike: 'BMW K75RT', date: '2024-05-31', text: 'Крутые ребята! Обратился с проблемами на своём (новом) мотоцикле BMW K75RT, в течение недели исправили не мало косяков. Моментов, которых не исправить без должного опыта и оборудования. Рекомендую это ателье, тем кто хочет быть уверенным в своем мотоцикле!' },
  { author: 'Денис Д.', bike: 'Harley-Davidson Sportster 883', date: '2024-07-12', text: 'Пригнали им 2 HD Sportster 883 под проекты bobber. Справились на 5+, байки получились - крутые, стильные и просто афигенские!) Ребятам огромное спасибо и респект за отношение к клиентам и делу!' },
  { author: 'Mikhail', bike: 'Harley-Davidson Sportster 1200', date: '2023-11-10', text: 'Заказал переделку своего Sportster 1200 в начале сезона, по срокам из-за большего количества заказов обещали месяц–1,5 сделали даже быстрее, сезон откатал, доволен как слон! 🔥 Хороший сервис, отдельное спасибо что помогли с доставкой, и сделали все быстро.' },
  { author: 'Владимир К.', bike: 'Harley-Davidson Roadster', date: '2024-04-27', text: 'Заехал, подготовить свой родстер к сезону, быстро согласовали весь проект, обговорили все детали и парни приступили к работе, все сделали ориентировочно за две недели и ровно в обещанный срок, выгнали обновлений родстер, который теперь уже боббер)' },
  { author: 'Иван Г.', bike: 'Yamaha FJR 1300', date: '2023-11-11', text: 'Летом заезжал делать свой мот, мастера ответственно подходят к работе, всё делают вовремя, у меня FJR 1300, и с ним справились, молодцы ребята!' },
  { author: 'Алексей', bike: 'Yamaha Drag Star', date: '2024-01-09', text: 'Знаю ребят более 5ти лет. Отличный сервис, не разу не пожалел что обращался. Последний раз отдал свою драгу для некторой кастомизации, очень доволен результатом.' },
]

export const advantages = [
  { title: 'Полный цикл в одной мастерской', text: 'Идею, подбор мотоцикла, сборку, покраску, электрику и обслуживание после выдачи ведёт одна команда.' },
  { title: 'Поможем с мотоциклом', text: 'Не обязательно приезжать со своим байком: подберём донора под концепцию или предложим мотоцикл из наличия.' },
  { title: 'Сначала проект, потом работа', text: 'Договор подписываем, когда уже готовы концепция, референсы, техзадание и полный расчёт стоимости.' },
  { title: 'Детали под ваш мотоцикл', text: 'Проектируем в 3D и вытачиваем на станках с ЧПУ: то, чего нет в каталогах, делаем сами.' },
  { title: 'Любые марки', text: 'Harley-Davidson, Triumph, Yamaha, BMW, Indian, Royal Enfield и Benda.' },
  { title: 'Год гарантии и сервис', text: 'Год гарантии, пока мотоцикл обслуживается у нас, и поддержка после выдачи: ТО, сезонная подготовка, новые доработки.', href: '/garantiya' },
]

/** @typedef {typeof projectsData[number]} Project */
export const projects = projectsData

/** @param {string} slug */
export const projectBySlug = slug => projects.find(p => p.slug === slug)
/** @param {string} slug */
export const serviceBySlug = slug => services.find(s => s.slug === slug)
/** @param {string} slug */
export const styleBySlug = slug => styles.find(s => s.slug === slug)

/** Russian plural: plural(24, ['работа', 'работы', 'работ']) → 'работы'. @param {number} n @param {[string, string, string]} forms */
export const plural = (n, forms) => {
  const a = Math.abs(n) % 100, b = a % 10
  return forms[a > 10 && a < 20 ? 2 : b === 1 ? 0 : b >= 2 && b <= 4 ? 1 : 2]
}

/** Responsive photo sources for a stored photo path (without size suffix), inside the site's base folder. @param {string} stem */
export const photoSrc = stem => {
  const p = base + stem
  if (!stem.startsWith('/images/photos/')) return { src: `${p}.webp`, srcset: `${p}-800.webp 800w, ${p}.webp 1536w`, blur: '' }
  // Real file widths: a wrong number here makes the browser pick a smaller file on sharp screens.
  const [large, small] = /** @type {Record<string, number[]>} */ (photoWidths)[stem.slice('/images/photos/'.length)] ?? [1600, 800]
  return { src: `${p}-1600.webp`, srcset: large > small ? `${p}-800.webp ${small}w, ${p}-1600.webp ${large}w` : `${p}-1600.webp ${large}w`, blur: `${p}-blur.webp` }
}

/** Inline style giving a project card the proportions of its cover. @param {{ gallery: { src: string }[] }} project */
export const cardStyle = project => `--a:${project.gallery[0] ? photoAspect(project.gallery[0].src) : .75}`

/** Width / height of a stored photo. @param {string} stem */
export const photoAspect = stem => /** @type {Record<string, number[]>} */ (photoWidths)[stem.replace('/images/photos/', '')]?.[2] ?? 1.5
