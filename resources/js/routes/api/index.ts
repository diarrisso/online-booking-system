import language from './language'
import documents from './documents'
import myAppointments from './my-appointments'
import profile from './profile'
import patients from './patients'
import doctor from './doctor'

const api = {
    language: Object.assign(language, language),
    documents: Object.assign(documents, documents),
    myAppointments: Object.assign(myAppointments, myAppointments),
    profile: Object.assign(profile, profile),
    patients: Object.assign(patients, patients),
    doctor: Object.assign(doctor, doctor),
}

export default api