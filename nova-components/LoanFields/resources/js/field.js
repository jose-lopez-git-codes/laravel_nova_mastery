import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
  app.component('index-loan-fields', IndexField)
  app.component('detail-loan-fields', DetailField)
  app.component('form-loan-fields', FormField)
})
