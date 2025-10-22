import AuthController from './AuthController'
import AppointmentController from './AppointmentController'
import DocumentController from './DocumentController'
import ProfileController from './ProfileController'

const Mobile = {
    AuthController: Object.assign(AuthController, AuthController),
    AppointmentController: Object.assign(AppointmentController, AppointmentController),
    DocumentController: Object.assign(DocumentController, DocumentController),
    ProfileController: Object.assign(ProfileController, ProfileController),
}

export default Mobile