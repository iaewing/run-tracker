# UnaWatch Embedded Application Makefile
# Target: ARM Cortex-M4 (or similar embedded platform)

# Toolchain
CROSS_COMPILE = arm-none-eabi-
CC = $(CROSS_COMPILE)gcc
CXX = $(CROSS_COMPILE)g++
OBJCOPY = $(CROSS_COMPILE)objcopy
OBJDUMP = $(CROSS_COMPILE)objdump
SIZE = $(CROSS_COMPILE)size

# Target MCU
MCU = cortex-m4
ARCH = armv7e-m

# Directories
SRC_DIR = src
INC_DIR = include
BUILD_DIR = build
SDK_DIR = unawatch-sdk

# Compiler flags
CFLAGS = -mcpu=$(MCU) -mthumb -mfloat-abi=hard -mfpu=fpv4-sp-d16
CFLAGS += -Os -g -Wall -Wextra
CFLAGS += -I$(INC_DIR) -I$(SDK_DIR)/include
CFLAGS += -std=c11

CXXFLAGS = $(CFLAGS) -std=c++17 -fno-exceptions -fno-rtti

# Linker flags
LDFLAGS = -mcpu=$(MCU) -mthumb -mfloat-abi=hard -mfpu=fpv4-sp-d16
LDFLAGS += -Wl,--gc-sections -Wl,-Map=$(BUILD_DIR)/output.map
LDFLAGS += -Tlinker.ld

# Libraries
LIBS = -lm -lc

# Source files
C_SOURCES = $(wildcard $(SRC_DIR)/*.c)
CXX_SOURCES = $(wildcard $(SRC_DIR)/*.cpp)
SDK_SOURCES = $(wildcard $(SDK_DIR)/src/*.c) $(wildcard $(SDK_DIR)/src/*.cpp)

OBJECTS = $(C_SOURCES:$(SRC_DIR)/%.c=$(BUILD_DIR)/%.o)
OBJECTS += $(CXX_SOURCES:$(SRC_DIR)/%.cpp=$(BUILD_DIR)/%.o)
OBJECTS += $(SDK_SOURCES:$(SDK_DIR)/src/%.c=$(BUILD_DIR)/sdk_%.o)
OBJECTS += $(SDK_SOURCES:$(SDK_DIR)/src/%.cpp=$(BUILD_DIR)/sdk_%.o)

# Target binary
TARGET = $(BUILD_DIR)/unawatch-app

# Default target
all: $(BUILD_DIR) $(TARGET).elf $(TARGET).hex $(TARGET).bin

# Create build directory
$(BUILD_DIR):
	mkdir -p $(BUILD_DIR)

# Compile C files
$(BUILD_DIR)/%.o: $(SRC_DIR)/%.c
	$(CC) $(CFLAGS) -c $< -o $@

# Compile C++ files
$(BUILD_DIR)/%.o: $(SRC_DIR)/%.cpp
	$(CXX) $(CXXFLAGS) -c $< -o $@

# Compile SDK C files
$(BUILD_DIR)/sdk_%.o: $(SDK_DIR)/src/%.c
	$(CC) $(CFLAGS) -c $< -o $@

# Compile SDK C++ files
$(BUILD_DIR)/sdk_%.o: $(SDK_DIR)/src/%.cpp
	$(CXX) $(CXXFLAGS) -c $< -o $@

# Link
$(TARGET).elf: $(OBJECTS)
	$(CXX) $(LDFLAGS) -o $@ $(OBJECTS) $(LIBS)
	$(SIZE) $@

# Generate hex file
$(TARGET).hex: $(TARGET).elf
	$(OBJCOPY) -O ihex $< $@

# Generate binary file
$(TARGET).bin: $(TARGET).elf
	$(OBJCOPY) -O binary $< $@

# Generate disassembly
$(TARGET).dis: $(TARGET).elf
	$(OBJDUMP) -d $< > $@

# Run simulator
run-simulator: $(TARGET).bin
	@echo "Starting UnaWatch simulator..."
	@echo "Binary: $(TARGET).bin"
	@echo "Note: This requires the UnaWatch simulator to be installed"
	# TODO: Add actual simulator command here

# Flash to device (requires hardware)
flash: $(TARGET).bin
	@echo "Flashing to device..."
	@echo "Note: This requires the device to be connected via SWD/JTAG"
	# TODO: Add actual flash command here

# Debug
debug: $(TARGET).elf
	@echo "Starting debug session..."
	# TODO: Add GDB debug command here

# Clean
clean:
	rm -rf $(BUILD_DIR)

# Install dependencies (SDK setup)
install-sdk:
	@echo "Setting up UnaWatch SDK..."
	@if [ ! -d "$(SDK_DIR)" ]; then \
		echo "Creating SDK directory structure..."; \
		mkdir -p $(SDK_DIR)/{src,include,lib}; \
		echo "SDK directory created. Please place SDK files in $(SDK_DIR)"; \
	else \
		echo "SDK directory already exists"; \
	fi

# Help
help:
	@echo "Available targets:"
	@echo "  all          - Build the application (default)"
	@echo "  clean        - Remove build files"
	@echo "  flash        - Flash binary to device"
	@echo "  run-simulator- Run in simulator"
	@echo "  debug        - Start debug session"
	@echo "  install-sdk  - Setup SDK directory structure"
	@echo "  help         - Show this help"

.PHONY: all clean flash run-simulator debug install-sdk help
