' CGA Myanmar - start the local dev server hidden (no console window).
' Used by the Startup shortcut so http://127.0.0.1:8000 is available after login.

Option Explicit

Dim shell, fso, project, php, cmd
Set shell = CreateObject("WScript.Shell")
Set fso = CreateObject("Scripting.FileSystemObject")

project = "C:\Project\cgamyanmar"
php = shell.ExpandEnvironmentStrings("%LOCALAPPDATA%") & "\Programs\PHP\current\php.exe"

If Not fso.FileExists(php) Then
    ' Fall back to whatever "php" is on PATH.
    php = "php"
End If

shell.CurrentDirectory = project
cmd = """" & php & """ artisan serve --host=127.0.0.1 --port=8000"

' 0 = hidden window, False = do not wait.
shell.Run cmd, 0, False
