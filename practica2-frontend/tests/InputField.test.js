/** @vitest-environment jsdom */
import { mount } from '@vue/test-utils'
import { describe, it, expect } from 'vitest'
import InputField from '../src/components/InputField.vue'

describe('InputField.vue', () => {
  it('renderiza el label y muestra errores correctamente', () => {
    const wrapper = mount(InputField, {
      props: { label: 'Correo', name: 'email', error: 'Correo inválido', modelValue: '' }
    })
    expect(wrapper.text()).toContain('Correo')
    expect(wrapper.text()).toContain('Correo inválido') // Renderizado exitoso
  })

  it('emite el evento update:modelValue al escribir', async () => {
    const wrapper = mount(InputField, {
      props: { label: 'Nombre', name: 'nombre', modelValue: '' }
    })
    const input = wrapper.find('input')
    await input.setValue('Diego') // Simulamos escritura

    expect(wrapper.emitted('update:modelValue')).toBeTruthy() // Evento exitoso
    expect(wrapper.emitted('update:modelValue')[0]).toEqual(['Diego'])
  })
})