import numpy as np
import matplotlib.pyplot as plt

# Objective Function Definition
# Simplified function: f(x1, x2) = 3x1^2 - 10x1 + 3x2^2 - 6x2 + 26
def objective_function(x1, x2):
    return 3*x1**2 - 10*x1 + 3*x2**2 - 6*x2 + 26

# Gradient Definition (Partial Derivatives)
def get_gradient(x1, x2):
    df_dx1 = 6*x1 - 10
    df_dx2 = 6*x2 - 6
    return df_dx1, df_dx2

# Gradient Descent Parameters
x1, x2 = 0.0, 0.0      # Initial Guess (Starting Point)
alpha = 0.1             # Learning Rate (Step Size)
epsilon = 1e-6          # Tolerance (Stopping Criterion)
max_iter = 1000         # Maximum Iterations

# Lists to store the history of values for visualization
history_x1 = [x1]
history_x2 = [x2]
history_f = [objective_function(x1, x2)]

# Gradient Descent Loop
print("Starting Gradient Descent...")

for i in range(max_iter):
    # Calculate gradients at the current point
    df_dx1, df_dx2 = get_gradient(x1, x2)
    
    # Check for convergence (Magnitude of the gradient)
    magnitude = np.sqrt(df_dx1**2 + df_dx2**2)
    
    if magnitude < epsilon:
        print(f"Convergence reached at iteration {i}.")
        break
        
    # Update variables using the Gradient Descent rule
    x1 = x1 - alpha * df_dx1
    x2 = x2 - alpha * df_dx2
    
    # Save the current state for visualization
    history_x1.append(x1)
    history_x2.append(x2)
    history_f.append(objective_function(x1, x2))

# Output Final Results
print("-" * 40)
print(f"Optimal Store Location: (x1* = {x1:.4f}, x2* = {x2:.4f})")
print(f"Minimum Value of Objective Function: {objective_function(x1, x2):.4f}")
print("-" * 40)

# --- Add draw
x_range = np.linspace(-1, 4, 100)
y_range = np.linspace(-1, 4, 100)
X, Y = np.meshgrid(x_range, y_range)
Z = objective_function(X, Y)

plt.figure(figsize=(8, 6))
plt.contour(X, Y, Z, levels=20, cmap='viridis') # Draw contour lines
plt.plot(history_x1, history_x2, '-o', color='red', label='Path') # Path of GD
plt.plot(x1, x2, 'X', color='yellow', markersize=10, label='Optimal') # Min point

plt.title('Optimization Path Visualization')
plt.xlabel('x1'); plt.ylabel('x2')
plt.legend(); plt.grid(True)
plt.show()
