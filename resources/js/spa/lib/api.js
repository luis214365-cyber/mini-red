import axios from 'axios'

// Misma sesión del login: axios manda solo la cookie y el token CSRF.
export default axios.create({ headers: { Accept: 'application/json' } })
