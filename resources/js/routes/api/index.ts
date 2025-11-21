import doctor from './doctor';
import documents from './documents';
import language from './language';
import myAppointments from './my-appointments';
import patients from './patients';
import profile from './profile';

const api = {
    language: Object.assign(language, language),
    documents: Object.assign(documents, documents),
    myAppointments: Object.assign(myAppointments, myAppointments),
    profile: Object.assign(profile, profile),
    patients: Object.assign(patients, patients),
    doctor: Object.assign(doctor, doctor),
};

export default api;
