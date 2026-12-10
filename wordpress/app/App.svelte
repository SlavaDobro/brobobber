<script>
  import { bb } from 'bb'
  import { page } from '$app/state'
  import { load } from './load.js'
  import Layout from '../../src/routes/+layout.svelte'
  import Home from '../../src/routes/+page.svelte'
  import About from '../../src/routes/o-nas/+page.svelte'
  import Services from '../../src/routes/uslugi/+page.svelte'
  import Service from '../../src/routes/uslugi/[slug]/+page.svelte'
  import Styles from '../../src/routes/motocikly/+page.svelte'
  import Style from '../../src/routes/motocikly/[slug]/+page.svelte'
  import Projects from '../../src/routes/proekty/+page.svelte'
  import Project from '../../src/routes/proekty/[slug]/+page.svelte'
  import Stock from '../../src/routes/v-nalichii/+page.svelte'
  import Process from '../../src/routes/process/+page.svelte'
  import Contacts from '../../src/routes/kontakty/+page.svelte'
  import Warranty from '../../src/routes/garantiya/+page.svelte'
  import Missing from '../../src/routes/+error.svelte'
  import Content from './Content.svelte'

  const routes = {
    '/': Home, '/o-nas': About, '/uslugi': Services, '/uslugi/[slug]': Service, '/motocikly': Styles, '/motocikly/[slug]': Style,
    '/proekty': Projects, '/proekty/[slug]': Project, '/v-nalichii': Stock, '/process': Process, '/kontakty': Contacts, '/garantiya': Warranty, '/404': Missing,
  }
  const data = load()
  page.data = data
  const Page = routes[bb.route] ?? Content
</script>

<Layout><Page {data} /></Layout>
