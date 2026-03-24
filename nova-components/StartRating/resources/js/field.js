import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
  app.component('index-start-rating', IndexField)
  app.component('detail-start-rating', DetailField)
  app.component('form-start-rating', FormField)
})
