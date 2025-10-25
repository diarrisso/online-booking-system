import MessageController from './MessageController';
import PasswordController from './PasswordController';
import ProfileController from './ProfileController';
import TwoFactorController from './TwoFactorController';
import VideoConferenceController from './VideoConferenceController';

const Settings = {
    ProfileController: Object.assign(ProfileController, ProfileController),
    PasswordController: Object.assign(PasswordController, PasswordController),
    TwoFactorController: Object.assign(TwoFactorController, TwoFactorController),
    MessageController: Object.assign(MessageController, MessageController),
    VideoConferenceController: Object.assign(VideoConferenceController, VideoConferenceController),
};

export default Settings;
