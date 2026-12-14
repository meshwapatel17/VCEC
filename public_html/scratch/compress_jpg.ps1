Add-Type -AssemblyName System.Drawing
$inputPath = "c:\Users\Dell\Music\ascent insitut4e\public\assets\images\staff_classroom_teacher.png"
$outputPath = "c:\Users\Dell\Music\ascent insitut4e\public\assets\images\staff_classroom_teacher.jpg"
$img = [System.Drawing.Image]::FromFile($inputPath)

$codec = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object { $_.MimeType -eq "image/jpeg" }
$encoderParams = New-Object System.Drawing.Imaging.EncoderParameters(1)
$encoderParams.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter([System.Drawing.Imaging.Encoder]::Quality, [long]82)

$img.Save($outputPath, $codec, $encoderParams)
$img.Dispose()

$outputSize = (Get-Item $outputPath).Length
Write-Output "JPEG Output size: $outputSize bytes"
