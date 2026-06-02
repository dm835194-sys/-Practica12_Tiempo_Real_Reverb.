/** @vitest-environment jsdom */
import { mount } from '@vue/test-utils'
import { describe, it, expect, vi } from 'vitest'
import axios from 'axios'
import PaginacionNav from '../src/components/PaginacionNav.vue'

vi.mock('axios')

describe('Componentes y Llamadas a la API', () => {
  
  it('hace una petición GET simulada a productos con Mocks', async () => {
    axios.get.mockResolvedValue({ 
      data: { data: [{ id: 1, nombre: 'Router MikroTik' }] } 
    })
    const response = await axios.get('/api/productos')
    expect(axios.get).toHaveBeenCalledWith('/api/productos')
    expect(response.data.data[0].nombre).toEqual('Router MikroTik')
  })

  it('PaginacionNav renderiza las páginas y prueba TODOS los botones', async () => {
    // Usamos la página 2 para que ningún botón esté bloqueado (disabled)
    const meta = { current_page: 2, last_page: 3 }
    const wrapper = mount(PaginacionNav, { props: { meta } })
    
    expect(wrapper.text()).toContain('Página 2 de 3')
    
    // El robot da clic en los 4 botones
    const botones = wrapper.findAll('button')
    await botones[0].trigger('click') // Primera
    await botones[1].trigger('click') // Anterior
    await botones[2].trigger('click') // Siguiente
    await botones[3].trigger('click') // Última
    
    // Verificamos que los 4 clics emitieron sus eventos
    expect(wrapper.emitted('cambio-pagina')).toBeTruthy()
    expect(wrapper.emitted('cambio-pagina').length).toBe(4)
  })
})