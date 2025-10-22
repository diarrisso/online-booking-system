import ProfileController from './ProfileController'
import PasswordController from './PasswordController'
import TwoFactorController from './TwoFactorController'
import MessageController from './MessageController'
import VideoConferenceController from './VideoConferenceController'

const Settings = {
    ProfileController: Object.assign(ProfileController, ProfileController),
    PasswordController: Object.assign(PasswordController, PasswordController),
    TwoFactorController: Object.assign(TwoFactorController, TwoFactorController),
    MessageController: Object.assign(MessageController, MessageController),
    VideoConferenceController: Object.assign(VideoConferenceController, VideoConferenceController),
}

export default Settings