/* Linker script for ARM Cortex-M4 UnaWatch Application */

/* Memory regions */
MEMORY
{
    FLASH (rx) : ORIGIN = 0x08000000, LENGTH = 512K  /* 512KB Flash */
    RAM (rwx)  : ORIGIN = 0x20000000, LENGTH = 128K  /* 128KB RAM */
}

/* Stack and heap sizes */
_Min_Stack_Size = 0x400;    /* 1KB minimum stack */
_Min_Heap_Size = 0x800;     /* 2KB minimum heap */

/* Entry point */
ENTRY(Reset_Handler)

/* Sections */
SECTIONS
{
    /* Vector table goes at the beginning of flash */
    .isr_vector :
    {
        . = ALIGN(4);
        KEEP(*(.isr_vector))
        . = ALIGN(4);
    } >FLASH

    /* Code section */
    .text :
    {
        . = ALIGN(4);
        *(.text)           /* .text sections (code) */
        *(.text*)          /* .text* sections (code) */
        *(.glue_7)         /* glue arm to thumb code */
        *(.glue_7t)        /* glue thumb to arm code */
        *(.eh_frame)
        KEEP (*(.init))     /* Init functions */
        KEEP (*(.fini))     /* Fini functions */
        . = ALIGN(4);
        _etext = .;        /* Define a global symbols at end of code */
    } >FLASH

    /* Constant data */
    .rodata :
    {
        . = ALIGN(4);
        *(.rodata)         /* .rodata sections (constants, strings, etc.) */
        *(.rodata*)        /* .rodata* sections (constants, strings, etc.) */
        . = ALIGN(4);
    } >FLASH

    /* ARM unwind sections */
    .ARM.extab :
    {
        *(.ARM.extab* .gnu.linkonce.armextab.*)
    } >FLASH

    .ARM :
    {
        __exidx_start = .;
        *(.ARM.exidx*)
        __exidx_end = .;
    } >FLASH

    /* Used by the startup to initialize data */
    _sidata = LOADADDR(.data);

    /* Initialized data sections in RAM */
    .data :
    {
        . = ALIGN(4);
        _sdata = .;        /* create a global symbol at data start */
        *(.data)           /* .data sections */
        *(.data*)          /* .data* sections */
        . = ALIGN(4);
        _edata = .;        /* define a global symbol at data end */
    } >RAM AT> FLASH

    /* Uninitialized data section */
    . = ALIGN(4);
    .bss :
    {
        /* This is used by the startup in order to initialize the .bss section */
        _sbss = .;         /* define a global symbol at bss start */
        __bss_start__ = _sbss;
        *(.bss)
        *(.bss*)
        *(COMMON)
        . = ALIGN(4);
        _ebss = .;         /* define a global symbol at bss end */
        __bss_end__ = _ebss;
    } >RAM

    /* User_heap_stack section, used to check that there is enough RAM left */
    ._user_heap_stack :
    {
        . = ALIGN(8);
        PROVIDE ( end = . );
        PROVIDE ( _end = . );
        . = . + _Min_Heap_Size;
        . = . + _Min_Stack_Size;
        . = ALIGN(8);
    } >RAM

    /* Remove information from the standard libraries */
    /DISCARD/ :
    {
        libc.a ( * )
        libm.a ( * )
        libgcc.a ( * )
    }

    /* Stack information for debugging */
    _estack = ORIGIN(RAM) + LENGTH(RAM);    /* end of RAM */
    
    /* Size calculations */
    _flash_used = SIZEOF(.text) + SIZEOF(.rodata) + SIZEOF(.data) + SIZEOF(.ARM.extab) + SIZEOF(.ARM);
    _ram_used = SIZEOF(.data) + SIZEOF(.bss);
    _flash_available = LENGTH(FLASH) - _flash_used;
    _ram_available = LENGTH(RAM) - _ram_used;
}

/* Provide symbols for startup code */
PROVIDE(_stack_top = _estack);
PROVIDE(_heap_start = _end);
PROVIDE(_heap_end = _stack_top - _Min_Stack_Size);
