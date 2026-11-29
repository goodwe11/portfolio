using UnityEngine;
using UnityEngine.EventSystems;
using UnityEngine.InputSystem;

public class UISelectionManager : MonoBehaviour
{
    private EventSystem eventSystem;
    private GameObject lastSelected;

    void Awake()
    {
        eventSystem = GetComponent<EventSystem>();
    }

    void Update()
    {
        if (eventSystem.currentSelectedGameObject != null)
        {
            lastSelected = eventSystem.currentSelectedGameObject;
        }
        else if (lastSelected != null)
        {
            if ((Gamepad.current != null && GamepadWasUsed()) || KeyboardWasUsed())
            {
                eventSystem.SetSelectedGameObject(lastSelected);
            }
        }
    }

    private bool GamepadWasUsed()
    {
        return Gamepad.current.dpad.ReadValue() != Vector2.zero ||
            Gamepad.current.leftStick.ReadValue() != Vector2.zero;
    }

    private bool KeyboardWasUsed()
    {
        var keyboard = Keyboard.current;
        return keyboard != null &&
            (keyboard.wKey.wasPressedThisFrame || keyboard.sKey.wasPressedThisFrame || keyboard.enterKey.wasPressedThisFrame);
    }
}
