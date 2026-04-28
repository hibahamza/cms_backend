# Flutter Player (Flutter 3.27.3)

This app plays images and videos in a loop for a given MAC device using the public API you added.

## Requirements
- Flutter 3.27.3 (use lutter --version to confirm)
- Android SDK / iOS tooling as needed

## Setup
`ash
cd application/flutter_player
flutter pub get
flutter run -d chrome   # or an emulator/device
`

## Configure and Test
- Base URL: set to your Laravel base, e.g. http://localhost/CMS_final_app/public
- MAC Address: e.g. C8:2E:47:00:33:25
- Buttons:
  - Load All  /public/api/devices/{mac}/media?type=all
  - Images  ?type=images
  - Videos  ?type=videos

The app will render images for 5 seconds each and play videos fully, looping through the list continuously.

