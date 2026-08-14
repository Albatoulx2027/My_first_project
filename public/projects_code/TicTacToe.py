import tkinter as tk
from tkinter import messagebox
import copy

# =========================
# Tic-Tac-Toe Project
# =========================

root = tk.Tk()
root.title("Tic-Tac-Toe")
root.geometry("420x520")
root.resizable(False, False)

# -------------------------
# Variables
# -------------------------

play_mode = tk.StringVar(value="Computer")
player_letter = tk.StringVar(value="X")
start_choice = tk.StringVar(value="Yes")

current_turn = "X"
game_over = False

# Dictionary for the board
board = {
    1: " ", 2: " ", 3: " ",
    4: " ", 5: " ", 6: " ",
    7: " ", 8: " ", 9: " "
}

buttons = {}

# -------------------------
# Functions
# -------------------------

def reset_board_dictionary():

    global board

    board = {
        1: " ", 2: " ", 3: " ",
        4: " ", 5: " ", 6: " ",
        7: " ", 8: " ", 9: " "
    }


def is_space_free(position):

    return board[position] == " "


def check_win(temp_board, letter):

    win_conditions = [
        [1, 2, 3],
        [4, 5, 6],
        [7, 8, 9],
        [1, 4, 7],
        [2, 5, 8],
        [3, 6, 9],
        [1, 5, 9],
        [3, 5, 7]
    ]

    for condition in win_conditions:

        if (
            temp_board[condition[0]] == letter and
            temp_board[condition[1]] == letter and
            temp_board[condition[2]] == letter
        ):

            return True

    return False


def check_draw():

    for key in board.keys():

        if board[key] == " ":
            return False

    return True


def enable_options():

    computer_radio.config(state="normal")
    player2_radio.config(state="normal")

    x_radio.config(state="normal")
    o_radio.config(state="normal")

    yes_radio.config(state="normal")
    no_radio.config(state="normal")

    start_button.config(state="normal")


def disable_options():

    computer_radio.config(state="disabled")
    player2_radio.config(state="disabled")

    x_radio.config(state="disabled")
    o_radio.config(state="disabled")

    yes_radio.config(state="disabled")
    no_radio.config(state="disabled")

    start_button.config(state="disabled")


def ask_restart():

    answer = messagebox.askyesno(
        "Play Again",
        "Do you want to start another game?"
    )

    if answer:

        enable_options()
        start_game()

    else:

        root.destroy()


def insert_letter(letter, position):

    global current_turn
    global game_over

    if is_space_free(position) and not game_over:

        board[position] = letter

        buttons[position].config(text=letter)

        # Check win
        if check_win(board, letter):

            game_over = True

            if play_mode.get() == "Computer":

                if letter == player_letter.get():
                    messagebox.showinfo("Result", "You Win!")

                else:
                    messagebox.showinfo("Result", "Computer Wins!")

            else:

                messagebox.showinfo(
                    "Result",
                    f"Player {letter} Wins!"
                )

            ask_restart()
            return

        # Check draw
        if check_draw():

            game_over = True

            messagebox.showinfo(
                "Result",
                "Draw Game!"
            )

            ask_restart()
            return

        # Change turn
        if current_turn == "X":
            current_turn = "O"
        else:
            current_turn = "X"

        # Computer move
        if (
            play_mode.get() == "Computer"
            and current_turn != player_letter.get()
        ):

            computer_move()


def player_click(position):

    global current_turn

    if game_over:
        return

    # Player vs Player
    if play_mode.get() == "Player2":

        insert_letter(current_turn, position)

    # Player vs Computer
    else:

        if current_turn == player_letter.get():

            insert_letter(player_letter.get(), position)


def computer_move():

    computer_letter = "O"

    if player_letter.get() == "O":
        computer_letter = "X"

    human_letter = player_letter.get()

    # Try to win
    for key in board.keys():

        if is_space_free(key):

            copy_board = copy.deepcopy(board)

            copy_board[key] = computer_letter

            if check_win(copy_board, computer_letter):

                insert_letter(computer_letter, key)
                return

    # Block player
    for key in board.keys():

        if is_space_free(key):

            copy_board = copy.deepcopy(board)

            copy_board[key] = human_letter

            if check_win(copy_board, human_letter):

                insert_letter(computer_letter, key)
                return

    # Center
    if is_space_free(5):

        insert_letter(computer_letter, 5)
        return

    # Corners
    corners = [1, 3, 7, 9]

    for corner in corners:

        if is_space_free(corner):

            insert_letter(computer_letter, corner)
            return

    # Sides
    sides = [2, 4, 6, 8]

    for side in sides:

        if is_space_free(side):

            insert_letter(computer_letter, side)
            return


def start_game():

    global current_turn
    global game_over

    reset_board_dictionary()

    game_over = False

    # Disable options after starting game
    disable_options()

    # Clear board
    for button in buttons.values():

        button.config(text="")

    # Choose who starts
    if start_choice.get() == "Yes":

        current_turn = player_letter.get()

    else:

        if player_letter.get() == "X":
            current_turn = "O"
        else:
            current_turn = "X"

    # Computer starts
    if (
        play_mode.get() == "Computer"
        and current_turn != player_letter.get()
    ):

        computer_move()


# -------------------------
# Top Frame
# -------------------------

frame_top = tk.Frame(root)
frame_top.pack(pady=10)

# Play With

tk.Label(
    frame_top,
    text="Play With"
).grid(row=0, column=0, sticky="w")

computer_radio = tk.Radiobutton(
    frame_top,
    text="Computer",
    variable=play_mode,
    value="Computer"
)

computer_radio.grid(row=0, column=1)

player2_radio = tk.Radiobutton(
    frame_top,
    text="Player2",
    variable=play_mode,
    value="Player2"
)

player2_radio.grid(row=0, column=2)

# Select X or O

tk.Label(
    frame_top,
    text="Select"
).grid(row=1, column=0, sticky="w")

x_radio = tk.Radiobutton(
    frame_top,
    text="X",
    variable=player_letter,
    value="X"
)

x_radio.grid(row=1, column=1)

o_radio = tk.Radiobutton(
    frame_top,
    text="O",
    variable=player_letter,
    value="O"
)

o_radio.grid(row=1, column=2)

# Start Choice

tk.Label(
    frame_top,
    text="Start the game"
).grid(row=2, column=0, sticky="w")

yes_radio = tk.Radiobutton(
    frame_top,
    text="Yes",
    variable=start_choice,
    value="Yes"
)

yes_radio.grid(row=2, column=1)

no_radio = tk.Radiobutton(
    frame_top,
    text="No",
    variable=start_choice,
    value="No"
)

no_radio.grid(row=2, column=2)

# Start Button

start_button = tk.Button(
    frame_top,
    text="Start",
    width=10,
    command=start_game
)

start_button.grid(
    row=1,
    column=4,
    rowspan=2,
    padx=20
)

# -------------------------
# Game Board
# -------------------------

frame_board = tk.Frame(root)
frame_board.pack(pady=20)

position = 1

for row in range(3):

    for column in range(3):

        button = tk.Button(
            frame_board,
            text="",
            width=8,
            height=4,
            font=("Arial", 20),
            bg="gray20",
            fg="black",
            activebackground="gray35",
            activeforeground="black",
            command=lambda pos=position: player_click(pos)
        )

        button.grid(
            row=row,
            column=column,
            padx=2,
            pady=2
        )

        buttons[position] = button

        position += 1

# -------------------------
# Run Program
# -------------------------

root.mainloop()