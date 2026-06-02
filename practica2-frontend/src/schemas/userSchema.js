import * as yup from 'yup'

export const userSchema = yup.object({
  name: yup.string().required('El nombre es obligatorio').min(3, 'Mínimo 3 caracteres'),
  email: yup.string().required('El correo es obligatorio').email('Correo no válido'),
  password: yup.string().required('La contraseña es obligatoria').min(8, 'Mínimo 8 caracteres'),
  password_confirmation: yup.string()
    .oneOf([yup.ref('password')], 'Las contraseñas no coinciden')
    .required('Confirma tu contraseña')
})