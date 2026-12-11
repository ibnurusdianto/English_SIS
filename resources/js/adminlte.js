

import * as bootstrap from 'bootstrap'

window.bootstrap = bootstrap

import { OverlayScrollbars } from 'overlayscrollbars'

import 'admin-lte'

function whenReady(fn) {
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', fn)
  } else {
    fn()
  }
}

function parseConfig(el, attr) {
  const raw = el.getAttribute(attr)
  if (!raw) return {}
  try {
    return JSON.parse(raw)
  } catch (e) {
    console.warn('AdminLTE: invalid JSON in', attr, e)
    return {}
  }
}

function initVectorMaps() {
  if (typeof window.jsVectorMap === 'undefined') return
  document.querySelectorAll('[data-jsvectormap]').forEach((el) => {
    if (el.dataset.jsvectormapReady || !el.id) return
    const config = parseConfig(el, 'data-jsvectormap-config')
    try {
      new window.jsVectorMap({ selector: '#' + el.id, ...config })
      el.dataset.jsvectormapReady = 'true'
    } catch (e) {
      console.warn('AdminLTE: jsVectorMap init failed (is the map data file loaded?)', e)
    }
  })
}

function initCalendars() {
  if (typeof window.FullCalendar === 'undefined') return
  document.querySelectorAll('[data-fullcalendar]').forEach((el) => {
    if (el.dataset.fullcalendarReady) return
    const config = parseConfig(el, 'data-fullcalendar-config')
    if (window.innerWidth < 768) {
      config.initialView = 'listWeek'
      config.height = 'auto'
    }
    new window.FullCalendar.Calendar(el, config).render()
    el.dataset.fullcalendarReady = 'true'
  })
}

function initSortables() {
  if (typeof window.Sortable === 'undefined') return

  document.querySelectorAll('[data-sortable]').forEach((el) => {
    if (el.dataset.sortableReady) return
    const options = parseConfig(el, 'data-sortable-options')
    window.Sortable.create(el, { animation: 150, ...options })
    el.dataset.sortableReady = 'true'
  })

  document.querySelectorAll('[data-sortable-kanban]').forEach((board) => {
    board.querySelectorAll('[data-sortable-group]').forEach((lane) => {
      if (lane.dataset.sortableReady) return
      window.Sortable.create(lane, {
        group: 'kanban-' + (board.id || 'board'),
        animation: 150,
      })
      lane.dataset.sortableReady = 'true'
    })
  })
}

function initDatePickers() {
  if (typeof window.flatpickr === 'undefined') return
  document.querySelectorAll('[data-flatpickr]').forEach((el) => {
    if (el.dataset.flatpickrReady) return
    window.flatpickr(el, parseConfig(el, 'data-flatpickr-config'))
    el.dataset.flatpickrReady = 'true'
  })
}

function initTomSelects() {
  if (typeof window.TomSelect === 'undefined') return
  document.querySelectorAll('[data-tom-select]').forEach((el) => {
    if (el.dataset.tomSelectReady) return
    try {
      new window.TomSelect(el, parseConfig(el, 'data-tom-select-config'))
      el.dataset.tomSelectReady = 'true'
    } catch (e) {
      console.warn('AdminLTE: Tom Select init failed', e)
    }
  })
}

function initDatatables() {
  if (typeof window.Tabulator === 'undefined') return
  document.querySelectorAll('[data-tabulator-config]').forEach((el) => {
    if (el.dataset.tabulatorReady) return
    try {
      new window.Tabulator(el, parseConfig(el, 'data-tabulator-config'))
      el.dataset.tabulatorReady = 'true'
    } catch (e) {
      console.warn('AdminLTE: Tabulator init failed (check the column/data config)', e)
    }
  })
}

function initEditors() {
  if (typeof window.Quill === 'undefined') return
  document.querySelectorAll('[data-quill]').forEach((el) => {
    if (el.dataset.quillReady) return

    const target = document.querySelector(el.getAttribute('data-quill-target'))
    let quill
    try {
      quill = new window.Quill(el, parseConfig(el, 'data-quill-config'))
    } catch (e) {
      console.warn('AdminLTE: Quill init failed', e)
      return
    }

    if (target && target.value) {
      quill.clipboard.dangerouslyPasteHTML(target.value)
    }

    if (target) {
      const sync = () => {

        target.value = quill.getText().trim() === '' ? '' : quill.root.innerHTML
      }
      quill.on('text-change', sync)

      el.closest('form')?.addEventListener('submit', sync)
    }

    el.dataset.quillReady = 'true'
  })
}

function initTreeviewA11y() {
  const sidebar = document.querySelector('.app-sidebar')
  if (!sidebar || typeof MutationObserver === 'undefined') return
  const observer = new MutationObserver((mutations) => {
    mutations.forEach((m) => {
      const link = m.target.querySelector(':scope > a.nav-link[aria-expanded]')
      if (link) link.setAttribute('aria-expanded', m.target.classList.contains('menu-open') ? 'true' : 'false')
    })
  })
  sidebar.querySelectorAll('li.nav-item').forEach((li) => {
    if (li.querySelector(':scope > ul.nav-treeview')) {
      observer.observe(li, { attributes: true, attributeFilter: ['class'] })
    }
  })
}

whenReady(() => {

  const sidebar = document.querySelector('.sidebar-wrapper')
  if (sidebar && window.innerWidth > 992) {
    OverlayScrollbars(sidebar, {
      scrollbars: { theme: 'os-theme-light', autoHide: 'leave', clickScroll: true },
    })
  }

  initVectorMaps()
  initCalendars()
  initSortables()
  initDatePickers()
  initTomSelects()
  initDatatables()
  initEditors()
  initTreeviewA11y()
})

import './custom.js'
