import AuthController from './AuthController'
import AppointmentController from './AppointmentController'
import DocumentController from './DocumentController'
import ProfileController from './ProfileController'
import MessageController from './MessageController'
import FamilyMemberController from './FamilyMemberController'
import VideoConferenceController from './VideoConferenceController'
import PrivacyController from './PrivacyController'
import Doctor from './Doctor'

const Mobile = {
    AuthController: Object.assign(AuthController, AuthController),
    AppointmentController: Object.assign(AppointmentController, AppointmentController),
    DocumentController: Object.assign(DocumentController, DocumentController),
    ProfileController: Object.assign(ProfileController, ProfileController),
    MessageController: Object.assign(MessageController, MessageController),
    FamilyMemberController: Object.assign(FamilyMemberController, FamilyMemberController),
    VideoConferenceController: Object.assign(VideoConferenceController, VideoConferenceController),
    PrivacyController: Object.assign(PrivacyController, PrivacyController),
    Doctor: Object.assign(Doctor, Doctor),
}

export default Mobile