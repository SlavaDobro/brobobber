// Projects grouped by model (client edits 2.0, Mikhail's idea): one card per model with the best
// photos of every build on it and one list of what the workshop can do with that model.
// `builds` are project slugs from projects.json, the first one gives the cover. `tuning` is a list
// of [group, items]; a model without it shows the work list of its single build.
import { projects, projectBySlug } from './data.js'

/** @typedef {{ slug: string, name: string, builds: string[], tuning?: [string, string[]][], note?: string }} ModelEntry */

/** @type {ModelEntry[]} */
const entries = [
  {
    slug: 'harley-davidson-sportster', name: 'Harley-Davidson Sportster',
    builds: ['harley-davidson-sportster-1200-full-back', 'harley-davidson-48-nardo-gray', 'harley-davidson-forty-eight-white', 'harley-davidson-sportster-48-2026',
      'harley-davidson-sportster-883-2008', 'harley-davidson-1200-roadster', 'harley-davidson-scrambler', 'harley-davidson-sportster-883', 'harley-davidson-sportster-1200-2019'],
    tuning: [
      ['Посадка и управление', ['Прямой руль, Z-bar или руль-палка', 'Сиденье-боббер на пружинах, в том числе в ромб', 'Выносы подножек, форварды, центральные или эндуро-подножки', 'ЧПУ-грипсы и кастомные зеркала', 'Лифт бака и занижение мотоцикла']],
      ['Покраска и кузов', ['Полная разборка и покраска рамы, мотора, дисков и вилки: больше 50 деталей', 'Бак в выбранном цвете: Nardo Gray, молочный, оранжевый, матовый синий', 'Укороченные и кастомные крылья, заднее крыло нашего изготовления', 'Обрезка рамы, плуг', 'Чернение вилки, покраска клапанных и боковых крышек, снятие хрома']],
      ['Свет и электрика', ['LED-фара и LED-поворотники, стоп-габариты', 'Боковая рамка номера с подсветкой', 'Перенос приборной панели', 'Беспроводная зарядка, сигнализация с бесключевым доступом', 'Вынос катушек зажигания, красные бронепровода, переделка проводки']],
      ['Выхлоп и мотор', ['Vance & Hines, в том числе Shortshots с флейтами', 'Фильтр нулевого сопротивления', 'Кастомный лючок бака']],
      ['Ходовая', ['Перебор вилки и новые амортизаторы, для скремблера с увеличенным ходом', 'Переход на звёзды и золотую цепь', 'Резина Michelin Commander 3, Avon Cobra, белобокая или с белыми буквами', 'Оригинальные дуги Harley-Davidson с резиновыми накладками']],
      ['Обслуживание', ['Большое ТО: масла, фильтры, свечи, тормозная жидкость, тросы', 'Чистка и ремонт бака', 'Детейлинг']],
    ],
  },
  {
    slug: 'triumph-bonneville', name: 'Triumph Bonneville',
    builds: ['triumph-bonneville-bobber', 'triumph-bobber-total-black', 'triumph-bonneville-t100', 'triumph-neo-cafe'],
    tuning: [
      ['Выхлоп и мотор', ['Наш выхлоп BROBOBBER или ZARD с керамическим покрытием', 'Прошивка на стенде без ограничителя скорости: около +7 л. с.', 'Перекраска двигателя с разбором']],
      ['Посадка', ['Сиденье ручной работы: алькантара, подогрев', 'Основа двухместного сиденья с нуля, декоративная крышка седла', 'Кастомный прямой руль']],
      ['Покраска и кузов', ['Короткие крылья спереди и сзади', 'Инжектор, накладки воздушного фильтра и сетка трансмиссии в чёрном', 'Диски в чёрный глянец или мат, чернение верха вилки', 'Накладки на бак, полиуретановая плёнка на окрашенные детали', 'Изменение геометрии рамы']],
      ['Свет и электроника', ['Поворотники Motogadget в руле, задние Rizoma с кронштейнами', 'Новая фара с кронштейном, фотохромная плёнка на фару', 'Приборная панель T&T, зеркала Motogadget', 'Навигация, регистратор с круговым обзором, SP Connect с зарядкой', 'Боковой кронштейн номера с подсветкой']],
      ['Ходовая и защита', ['Замена траверс, вилки и колёсных дисков', 'Защита радиатора и картера, дуги Triumph', 'Белые буквы на резине']],
      ['Мелочи', ['Оригинальная сумка Triumph с кронштейном', 'Кастомный лючок бензобака', 'Кронштейн замка зажигания на заказ']],
    ],
  },
  {
    slug: 'harley-davidson-fat-boy', name: 'Harley-Davidson Fat Boy',
    builds: ['harley-davidson-fat-boy'],
    note: 'Ещё один чёрный Fat Boy 2021 мы привезли из США под заказчика, разобрали, покрасили и собрали заново. Руль и сиденье сделали под рост владельца, так что на нём удобно и высокому человеку. Его работы тоже в списке ниже.',
    tuning: [
      ['Детали Thunderbike и Kellermann', ['Заднее крыло Thunderbike шириной 260 мм ручной работы, с доработкой геометрии и посадочных мест под LED-оптику', 'Сиденье, руль, накладка воздушного фильтра и крышка первичной передачи Thunderbike', 'Поворотники Kellermann, в том числе Atto DF Blinker Set Chrome', 'Зеркала Motogadget']],
      ['Посадка', ['Кастомный руль со своей геометрией, удобный и при высоком росте', 'Сиденья из натуральной кожи: форма, прострочка и тиснение под проект', 'Фрезерованные алюминиевые заглушки руля нашего изготовления']],
      ['Кузов и колёса', ['Полная разборка, покраска и сборка', 'Укороченные кастомные крылья, нижний обтекатель (плуг), дуги безопасности', 'Двухцветные диски с алмазной проточкой', 'Оригинальные фрезерованные диски в чёрном глянце с проточкой по ободу', 'Шины Metzeler 140/75 R17 и 200/55 R17']],
      ['Выхлоп', ['Vance & Hines из США', 'DS&CS с регулируемыми заслонками: громкость меняется']],
    ],
  },
  {
    slug: 'suzuki-boulevard', name: 'Suzuki Boulevard',
    builds: ['suzuki-boulevard-m50', 'suzuki-boulevard-m109r'],
    tuning: [
      ['Внешний вид', ['Полная покраска, аэрография', 'Тюнинг-комплект пластика из США', 'Фара Ducati Diavel, кастомные поворотники, зеркала Rizoma', 'Состаренные кожаные сумки с авторским оформлением']],
      ['Ходовая и посадка', ['Заднее колесо 300 мм', 'Пневмоподвеска', 'Сиденье по индивидуальному заказу', 'Агрессивная резина']],
      ['Выхлоп', ['Наш выхлоп BROBOBBER']],
      ['Электроника для дальней дороги', ['Видеорегистраторы и зарядки', 'GPS-метки и датчики слепых зон', 'Пневмосигнал']],
    ],
  },
  { slug: 'harley-davidson-v-rod', name: 'Harley-Davidson V-Rod', builds: ['harley-davidson-v-rod'] },
  { slug: 'triumph-rocket-3r', name: 'Triumph Rocket 3 R', builds: ['triumph-rocket-3r'] },
  { slug: 'harley-davidson-heritage-114', name: 'Harley-Davidson Heritage Classic 114', builds: ['harley-davidson-heritage-114'] },
  { slug: 'indian-scout-bobber', name: 'Indian Scout Bobber', builds: ['indian-scout-bobber'] },
  { slug: 'yamaha-v-max-1700', name: 'Yamaha V-Max 1700', builds: ['yamaha-v-max-1700'] },
  { slug: 'yamaha-xvs-1100', name: 'Yamaha XVS 1100', builds: ['yamaha-xvs-1100'] },
  { slug: 'bmw-k100', name: 'BMW K100', builds: ['bmw-k100'] },
  { slug: 'suzuki-dr-z400', name: 'Suzuki DR-Z400', builds: ['suzuki-dr-z400'] },
]

/** How many photos of each build the "all builds" view shows. */
const BEST = 4

export const models = entries.map(entry => {
  const builds = entry.builds.map(slug => {
    const project = projectBySlug(slug)
    if (!project) throw new Error(`models.js: no project ${slug}`)
    return project
  })
  const single = builds.length === 1
  return {
    ...entry,
    builds,
    brand: builds[0].brand,
    styles: [...new Set(builds.map(b => b.style).filter(Boolean))],
    /** @type {[string, string[]][]} */
    tuning: entry.tuning ?? (builds[0].works.length ? [['', builds[0].works]] : []),
    specs: single ? builds[0].specs : [],
    // The best photos: the first few of every build, or the whole gallery of a single build.
    gallery: single ? builds[0].gallery : builds.flatMap(b => b.gallery.slice(0, BEST)),
    cover: builds[0].gallery[0],
    photos: builds.reduce((sum, b) => sum + b.gallery.length, 0),
    tuningCount: (entry.tuning ?? []).reduce((sum, [, items]) => sum + items.length, 0) || builds[0].works.length,
  }
})

/** @typedef {typeof models[number]} Model */

/** @param {string} slug */
export const modelBySlug = slug => models.find(m => m.slug === slug)
/** The model a build belongs to. @param {string} slug */
export const modelOfBuild = slug => models.find(m => m.builds.some(b => b.slug === slug))

// Every project should sit in a model, or it disappears from the archive.
const missing = projects.filter(p => !modelOfBuild(p.slug))
if (missing.length) throw new Error(`models.js: projects without a model: ${missing.map(p => p.slug).join(', ')}`)
